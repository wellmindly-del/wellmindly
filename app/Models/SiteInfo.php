<?php  
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class SiteInfo extends Model
{
    protected $table = 'site_Info';

    protected $fillable = ['data_key', 'data_value'];
}
