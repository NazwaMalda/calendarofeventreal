<?php

namespace App\Models\Traits;

trait CreateBy {
    public static function boot()
    {
       parent::boot();
       static::creating(function($model)
       {
           $user = \Auth::user();
           $model->created_by = $user->name;
           $model->updated_by = $user->name;
       });
       static::updating(function($model)
       {
           $user = \Auth::user();
           $model->updated_by = $user->name;
       });
   }
}