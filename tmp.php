<?php App\Models\User::where('id', '>', 0)->update(['is_admin' => 1]); echo "Admin set";
