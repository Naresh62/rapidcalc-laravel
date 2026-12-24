<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RapidCalcSupportMessage extends Model {
 protected $table='support_messages';
 protected $guarded=['id'];
 public const STATUSES=['new'=>'New','reviewing'=>'Reviewing','resolved'=>'Resolved','closed'=>'Closed'];
}
