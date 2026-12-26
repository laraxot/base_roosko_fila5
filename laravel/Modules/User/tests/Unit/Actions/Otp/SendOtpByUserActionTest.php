<?php

declare(strict_types=1);
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Mockery\MockInterface;
use Modules\User\Actions\Otp\Hasher;
use Modules\User\Actions\Otp\SendOtpByUserAction;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Datas\PasswordData;
use Modules\User\Notifications\Auth\Otp;
use Modules\User\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

describe('SendOtpByUserAction', function () {
    it('generates and sends an OTP to the user', function () {
        Notification::fake();

        $credentialExpiry = Carbon::now()->addDays(60)->startOfSecond();
        $user = UserFactory::new()->createOne([
            'email' => 'otp-'.uniqid('', true).'@example.com',
            'password_expires_at' => $credentialExpiry,
        ]);

        $passwordData = PasswordData::from([
            'otp_expiration_minutes' => 10,
        ]);

        $mockStr = configureMock(Str::class, function (MockInterface $mock): void {
            $mock->allows(['random' => 'random-otp-12']);
        });

        // Il mutator di BaseUser conserva solo un valore gia' hashato: il finto hasher
        // deve restituire un hash vero, altrimenti il model lo riasha.
        $hashedOtp = Hash::make('random-otp-12');
        $mockHasher = configureMock(Hasher::class, function (MockInterface $mock) use ($hashedOtp): void {
            $mock->allows(['make' => $hashedOtp]);
        });

        $action = new SendOtpByUserAction($passwordData, $mockStr, $mockHasher);

        $now = Carbon::now();
        Carbon::setTestNow($now);

        $action->execute($user);

        $user->refresh();
        Assert::assertSame($hashedOtp, $user->password);
        Assert::assertTrue($user->is_otp);
        Assert::assertSame($now->copy()->addMinutes(10)->toDateTimeString(), $user->otp_expires_at?->format('Y-m-d H:i:s'));
        // La scadenza dell'OTP non tocca quella della credenziale: scriverla li' chiudeva
        // fuori l'utente dopo 5 minuti (module_quaeris_fila5#119).
        Assert::assertSame($credentialExpiry->toDateTimeString(), $user->password_expires_at?->format('Y-m-d H:i:s'));

        Notification::assertSentOnDemand(
            Otp::class,
            function (Otp $notification, array $channels, object $notifiable) use ($user): bool {
                /** @var array<string, string> $routes */
                $routes = $notifiable->routes ?? [];

                return ($routes['mail'] ?? null) === $user->email
                    && $notification->user->id === $user->id
                    && $notification->code === 'random-otp-12';
            }
        );

        Carbon::setTestNow();
    })->group('USER-OTP-SEND-INV-1', 'USER-OTP-SEND-INV-2');
});
