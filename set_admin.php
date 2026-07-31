<?php
use App\Models\User;

$u = User::first();
if ($u) {
    $u->role = 'admin';
    $u->save();
    echo "Admin role updated for user ID: " . $u->id . "\n";
} else {
    echo "No users found.\n";
}
