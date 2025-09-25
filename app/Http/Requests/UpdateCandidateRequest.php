<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCandidateRequest extends FormRequest {
  public function authorize():bool {
    return $this->user()->can('candidate-update');
  }
  public function rules(): array {
    $id = $this->route('candidate');
    return [
      'first_name'=>'sometimes|required|string|max:100',
      'last_name'=>'sometimes|required|string|max:100',
      'email'=>"sometimes|required|email|unique:candidates,email,{$id}",
      'phone'=>'nullable|string|max:50',
      'languages'=>'array',
      'skills'=>'array',
      'summary'=>'nullable|string'
    ];
  }
}

?>