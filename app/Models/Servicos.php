<?phpIlluminate\Database\Eloquent\MassAssignmentException
vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php:726

Add [nome] to fillable property to allow mass assignment on [App\Models\Setores].

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicos extends Model
{
    protected $table = 'servicos';

    protected $fillable = [
        'nome',
    ];
}