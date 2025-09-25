<?php

namespace App\Http\Resource;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CandidateResource extends JsonResource {
  public function toArray($request) {
    return [
      'id'=>$this->id,
      'name'=> trim($this->first_name.' '.$this->last_name),
      'email'=>$this->email,
      'phone'=>$this->phone,
      'languages'=>$this->languages ?? [],
      'skills'=>$this->skills ?? [],
      'summary'=>$this->summary,
      'created_at'=>$this->created_at,
    ];
  }
}

?>