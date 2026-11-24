<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Attach a local uploaded image to a model as primary or secondary media.
     */
    public function attachLocal(
        Model $model,
        UploadedFile $file,
        bool $isPrimary = false,
        ?string $altAr = null,
        ?string $altEn = null,
        string $disk = 'public',
        string $directory = 'media'
    ): Media {
        if ($isPrimary) {
            $this->resetPrimary($model);
        }

        $extension = $file->getClientOriginalExtension() ?: 'webp';
        $filename = Str::random(40) . '.' . $extension;
        $path = $file->storeAs($directory, $filename, $disk);

        return $model->media()->create([
            'source' => 'local',
            'disk' => $disk,
            'path' => $path,
            'alt_text_ar' => $altAr,
            'alt_text_en' => $altEn,
            'is_primary' => $isPrimary,
            'sort_order' => $model->media()->count() + 1,
        ]);
    }

    /**
     * Attach an external CDN URL to a model.
     */
    public function attachExternal(
        Model $model,
        string $url,
        bool $isPrimary = false,
        ?string $altAr = null,
        ?string $altEn = null
    ): Media {
        if ($isPrimary) {
            $this->resetPrimary($model);
        }

        return $model->media()->create([
            'source' => 'external',
            'external_url' => trim($url),
            'alt_text_ar' => $altAr,
            'alt_text_en' => $altEn,
            'is_primary' => $isPrimary,
            'sort_order' => $model->media()->count() + 1,
        ]);
    }

    /**
     * Replace primary media for a model. Deletes any previous primary media and attaches the new one.
     */
    public function replacePrimaryLocal(
        Model $model,
        UploadedFile $file,
        ?string $altAr = null,
        ?string $altEn = null,
        string $disk = 'public',
        string $directory = 'media'
    ): Media {
        $this->deletePrimaryMedia($model);
        return $this->attachLocal($model, $file, true, $altAr, $altEn, $disk, $directory);
    }

    /**
     * Replace primary external URL for a model. Deletes any previous primary media and attaches the new URL.
     */
    public function replacePrimaryExternal(
        Model $model,
        string $url,
        ?string $altAr = null,
        ?string $altEn = null
    ): Media {
        $this->deletePrimaryMedia($model);
        return $this->attachExternal($model, $url, true, $altAr, $altEn);
    }

    /**
     * Delete the primary media for a model if one exists.
     */
    public function deletePrimaryMedia(Model $model): void
    {
        $primary = $model->primaryImage;
        if ($primary) {
            $this->deleteMedia($primary);
        }
    }

    /**
     * Reset is_primary flag for existing media on the parent model.
     */
    public function resetPrimary(Model $model): void
    {
        $model->media()->where('is_primary', true)->update(['is_primary' => false]);
    }

    /**
     * Delete a media item and its physical file.
     * File deletion is safely handled via the Media model lifecycle after transaction commit.
     */
    public function deleteMedia(Media $media): bool
    {
        return (bool) $media->delete();
    }

    /**
     * Delete all media items associated with a given model.
     */
    public function deleteAllMedia(Model $model): void
    {
        $model->media()->cursor()->each(function (Media $media) {
            $media->delete();
        });
    }

    /**
     * Safely delete the physical file associated with a local media record.
     * Defer execution until after the active database transaction commits.
     */
    public function deletePhysicalFile(Media $media): void
    {
        // 1. Only local media should be deleted from storage (never external CDN URLs)
        if ($media->source !== 'local') {
            return;
        }

        $path = $media->path;
        if (empty($path)) {
            return;
        }

        // 2. Guard against external URL strings stored in path or scheme prefixes
        if (preg_match('/^(https?:)?\/\//i', $path)) {
            return;
        }

        // 3. Security: Prevent path traversal
        if (str_contains($path, '..')) {
            Log::warning("Suspicious media path traversal prevented: {$path}", [
                'media_id' => $media->id,
            ]);
            return;
        }

        // Normalize path and prevent directory traversal / empty / root deletion
        $trimmedPath = ltrim(trim($path), '/\\');
        if ($trimmedPath === '' || in_array($trimmedPath, ['.', '..'], true)) {
            return;
        }

        $disk = $media->disk ?: 'public';
        $mediaId = $media->id;

        DB::afterCommit(function () use ($disk, $trimmedPath, $mediaId) {
            try {
                // Safety: Verify no other active Media records still reference this physical file
                $stillInUse = Media::query()
                    ->where('id', '!=', $mediaId)
                    ->where('disk', $disk)
                    ->where(function ($query) use ($trimmedPath) {
                        $query->where('path', $trimmedPath)
                            ->orWhere('path', '/' . $trimmedPath)
                            ->orWhere('path', '\\' . $trimmedPath);
                    })
                    ->exists();

                if ($stillInUse) {
                    Log::info("Skipping physical media file deletion: file is still referenced by another Media record.", [
                        'media_id' => $mediaId,
                        'disk' => $disk,
                        'path' => $trimmedPath,
                    ]);
                    return;
                }

                $storageDisk = Storage::disk($disk);
                if ($storageDisk->exists($trimmedPath)) {
                    $storageDisk->delete($trimmedPath);
                }
            } catch (\Throwable $e) {
                Log::error("Failed to delete media file from storage [Media ID: {$mediaId}, Disk: {$disk}, Path: {$trimmedPath}]: " . $e->getMessage(), [
                    'exception' => $e,
                ]);
            }
        });
    }
}
