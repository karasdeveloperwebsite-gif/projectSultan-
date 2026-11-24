<?php

namespace Tests\Feature;

use App\Livewire\Admin\Inquiries\ContactMessageIndex;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Livewire\Livewire;
use Tests\TestCase;

class ContactMessageManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_contact_message_creation_and_validation(): void
    {
        $validData = [
            'name' => 'Ahmed Mahmoud',
            'email' => 'ahmed@example.com',
            'phone' => '+201012345678',
            'subject' => 'Inquiry regarding royal salon',
            'message' => 'Hello, I would like to inquire about the pricing and customization options.',
            'preferred_locale' => 'ar',
        ];

        // Validate required fields
        $rules = [
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:191'],
            'message' => ['required', 'string'],
            'preferred_locale' => ['nullable', 'in:ar,en'],
        ];

        $validator = Validator::make($validData, $rules);
        $this->assertFalse($validator->fails());

        // Validate failing cases (missing name, invalid email)
        $invalidValidator = Validator::make([
            'name' => '',
            'email' => 'not-an-email',
            'message' => '',
        ], $rules);
        $this->assertTrue($invalidValidator->fails());
        $this->assertArrayHasKey('name', $invalidValidator->errors()->toArray());
        $this->assertArrayHasKey('email', $invalidValidator->errors()->toArray());
        $this->assertArrayHasKey('message', $invalidValidator->errors()->toArray());

        // Persist message
        $message = ContactMessage::create($validData);
        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'email' => 'ahmed@example.com',
            'status' => 'new',
        ]);
        $this->assertNull($message->read_at);
    }

    public function test_view_message_marks_as_read_in_livewire(): void
    {
        $this->actingAs($this->admin);

        $message = ContactMessage::factory()->unread()->create();
        $this->assertSame('new', $message->status);
        $this->assertNull($message->read_at);

        Livewire::test(ContactMessageIndex::class)
            ->call('viewMessage', $message->id)
            ->assertSet('showMessageModal', true)
            ->assertSet('selectedMessage.id', $message->id);

        $message->refresh();
        $this->assertSame('read', $message->status);
        $this->assertNotNull($message->read_at);
    }

    public function test_contact_message_status_lifecycle_and_helpers(): void
    {
        $message = ContactMessage::factory()->unread()->create();

        // 1. Mark as read
        $message->markAsRead();
        $this->assertSame('read', $message->status);
        $this->assertNotNull($message->read_at);

        // 2. Mark as replied
        $message->markAsReplied();
        $this->assertSame('replied', $message->status);

        // 3. Mark as archived
        $message->markAsArchived();
        $this->assertSame('archived', $message->status);
    }

    public function test_update_status_and_delete_via_livewire(): void
    {
        $this->actingAs($this->admin);

        $message = ContactMessage::factory()->unread()->create();

        // Update status via Livewire
        Livewire::test(ContactMessageIndex::class)
            ->call('updateStatus', $message->id, 'replied');

        $this->assertSame('replied', $message->fresh()->status);

        // Delete message via Livewire
        Livewire::test(ContactMessageIndex::class)
            ->call('deleteMessage', $message->id);

        $this->assertDatabaseMissing('contact_messages', [
            'id' => $message->id,
        ]);
    }

    public function test_contact_message_scopes_and_filtering(): void
    {
        $this->actingAs($this->admin);

        $newMsg = ContactMessage::factory()->unread()->create(['name' => 'Sara Al-Otaibi']);
        $readMsg = ContactMessage::factory()->read()->create(['name' => 'Khaled Nour']);
        $archivedMsg = ContactMessage::factory()->archived()->create(['name' => 'Omar Mostafa']);

        // Scope unread
        $unreadIds = ContactMessage::unread()->pluck('id');
        $this->assertTrue($unreadIds->contains($newMsg->id));
        $this->assertFalse($unreadIds->contains($readMsg->id));
        $this->assertFalse($unreadIds->contains($archivedMsg->id));

        // Scope byStatus
        $archivedIds = ContactMessage::byStatus('archived')->pluck('id');
        $this->assertTrue($archivedIds->contains($archivedMsg->id));
        $this->assertFalse($archivedIds->contains($newMsg->id));

        // Filter via Livewire component
        Livewire::test(ContactMessageIndex::class)
            ->set('filterStatus', 'archived')
            ->assertSee('Omar Mostafa')
            ->assertDontSee('Sara Al-Otaibi')
            ->set('filterStatus', '')
            ->set('search', 'Sara')
            ->assertSee('Sara Al-Otaibi')
            ->assertDontSee('Omar Mostafa');
    }
}
