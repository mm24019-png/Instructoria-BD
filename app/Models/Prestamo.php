<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{

protected $table = 'prestamos';
protected $fillable = ['libro_id', 'user_id', 'fecha_prestamo', 'fecha_devolucion'];

  public function libro()
{
    return $this->belongsTo(Libro::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

}
