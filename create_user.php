<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'user@example.com';
$user = User::where('email', $email)->first();

if (!$user) {
    $user = User::create([
        'name' => 'User Test',
        'email' => $email,
        'password' => Hash::make('password'),
        'role' => 'user'
    ]);
    echo "Created user test successfully. Email: {$email}, Password: password, Role: user\n";
} else {
    echo "User test already exists. Email: {$email}, Role: {$user->role}\n";
}
