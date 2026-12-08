<?php

declare(strict_types=1);

use App\Enums\WorkOrderStatus;
use App\Mail\NotificationMail;
use App\Models\ContactMessage;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\Notification\NotificationService;
use App\Services\WorkOrderService;
use App\Support\Contact;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

function realCustomer(): User
{
    return User::factory()->customer()->create(['email' => 'rina.asli@gmail.com', 'phone' => '085712345678']);
}

function liveChannels(): void
{
    config([
        'mail.default' => 'smtp',
        'mail.mailers.smtp.host' => 'smtp.gmail.com',
        'mail.mailers.smtp.username' => 'toko@gmail.com',
        'mail.mailers.smtp.password' => 'rahasia',
        'services.whatsapp.driver' => 'http',
        'services.whatsapp.api_url' => 'https://gateway.test/send',
        'services.whatsapp.token' => 'token',
    ]);
}

test('form login tidak lagi menawarkan ingat saya dan cookie ingat tidak dibuat', function () {
    $this->get(route('login'))->assertDontSee('Ingat Saya')->assertDontSee('name="remember"', false)->assertSee('Lupa Password?');
    $this->get(route('internal.login'))->assertDontSee('Ingat Saya')->assertSee('Lupa Password?');

    $user = User::factory()->customer()->create(['remember_token' => null]);
    $response = $this->post(route('login'), ['email' => $user->email, 'password' => 'password', 'remember' => 'on']);

    $this->assertAuthenticatedAs($user);
    expect(collect($response->headers->getCookies())->contains(fn ($c) => str_starts_with($c->getName(), 'remember_')))->toBeFalse()
        ->and($user->fresh()->remember_token)->toBeNull();
});

test('nomor HP dinormalkan dan divalidasi', function () {
    expect(Contact::normalizePhone('+62 857-1234-5678'))->toBe('085712345678')
        ->and(Contact::normalizePhone('6285712345678'))->toBe('085712345678')
        ->and(Contact::internationalPhone('0857 1234 5678'))->toBe('6285712345678')
        ->and(Contact::isValidPhone('+14155552671'))->toBeTrue()
        ->and(Contact::isValidPhone('12345'))->toBeFalse();

    $data = ['name' => 'Rina', 'email' => 'rina.baru@gmail.com', 'password' => 'password123', 'password_confirmation' => 'password123'];

    $this->post(route('register'), $data + ['phone' => 'abc'])->assertSessionHasErrors('phone');
    $this->post(route('register'), $data + ['phone' => '+62 857-0000-1111'])->assertSessionHasNoErrors();
    expect(User::where('email', 'rina.baru@gmail.com')->value('phone'))->toBe('085700001111');
});

test('email dan WhatsApp benar-benar terkirim untuk customer dengan kontak asli', function () {
    liveChannels();
    Mail::fake();
    Http::fake(['gateway.test/*' => Http::response(['status' => true])]);

    app(NotificationService::class)->send(realCustomer(), 'ticket_reply', ['title' => 'Balasan', 'message' => 'Sudah dibalas']);

    Mail::assertSent(NotificationMail::class, fn ($mail) => $mail->hasTo('rina.asli@gmail.com'));
    Http::assertSent(fn ($request) => $request['target'] === '6285712345678' && str_contains($request['message'], 'Sudah dibalas'));
});

test('akun demo tidak pernah dikirimi, dan kredensial kosong tidak memutus alur', function () {
    liveChannels();
    Mail::fake();
    Http::fake();
    $demo = User::factory()->customer()->create(['email' => 'customer1@gmail.com', 'phone' => '081210000009']);

    app(NotificationService::class)->send($demo, 'ticket_reply', ['title' => 'x']);

    Mail::assertNothingSent();
    Http::assertNothingSent();

    config(['mail.mailers.smtp.password' => null, 'services.whatsapp.token' => null]);

    expect(app(NotificationService::class)->send(realCustomer(), 'ticket_reply', ['title' => 'x']))->toBeTrue();
    Mail::assertNothingSent();
    Http::assertNothingSent();
});

test('lupa password mengirim link, dan staf kembali ke login internal', function () {
    Notification::fake();
    $staff = User::factory()->sales()->create(['email' => 'budi.asli@gmail.com']);

    $this->post(route('password.email'), ['email' => $staff->email])->assertSessionHasNoErrors();

    Notification::assertSentTo($staff, ResetPassword::class, function ($notification) use ($staff) {
        $this->get(route('password.reset', ['token' => $notification->token, 'email' => $staff->email]))->assertOk()->assertSee($notification->token);
        $this->post(route('password.update'), ['token' => $notification->token, 'email' => $staff->email, 'password' => 'passwordbaru1', 'password_confirmation' => 'passwordbaru1'])
            ->assertRedirect(route('internal.login'));

        return true;
    });
});

test('balasan pesan kontak dikirim ke pengirim yang belum punya akun', function () {
    Mail::fake();
    $message = ContactMessage::create(['name' => 'Tono', 'phone' => '085799998888', 'email' => 'tono.asli@gmail.com', 'topic' => 'sales', 'status' => 'unread']);

    $this->actingAs(User::factory()->sales()->create())->post(route('admin.contact-messages.reply', $message), ['reply' => 'Unit tersedia'])->assertRedirect();

    Mail::assertSent(NotificationMail::class, fn ($mail) => $mail->hasTo('tono.asli@gmail.com') && $mail->data['detail'] === 'Unit tersedia');
});

test('detail work order tanpa card mekanik, jam pengerjaan tetap tampil', function () {
    $mechanic = User::factory()->mechanic()->create();
    $workOrder = WorkOrder::factory()->create(['assigned_mechanic_id' => $mechanic->id, 'status' => WorkOrderStatus::Queued, 'started_at' => null]);

    $this->actingAs($mechanic);
    app(WorkOrderService::class)->updateStatus($workOrder, WorkOrderStatus::InProgress);

    expect($workOrder->fresh()->started_at)->not->toBeNull()
        ->and(Route::has('admin.work-orders.assign'))->toBeFalse();

    $this->get(route('admin.work-orders.show', $workOrder))
        ->assertOk()
        ->assertDontSee('Kepala Mekanik yang Bertugas')
        ->assertDontSee('Tugaskan')
        ->assertSee('Mulai: '.$workOrder->fresh()->started_at->format('d M Y H:i'));
});
