<!-- <?php 

use App\Policies\AdminPolicy;
use Illuminate\Support\Facades\Gate;
use App\Policies\AdminPolicy;



public function boot(): void
{
    $this->registerPolicies();

   Gate::define('access-admin', [AdminPolicy::class, 'accessAdmin']);
   Gate::define('access-super-admin', [AdminPolicy::class, 'accessSuperAdmin']);
   Gate::define('admin-only', function ($user) {
        return $user->is_admin;
     });
    
}



 -->