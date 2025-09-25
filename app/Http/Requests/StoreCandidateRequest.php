<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCandidateRequest extends FormRequest {
  public function authorize():bool {
    return $this->user()->can('candidate.create');
  }

  public function rules(): array {
    return [
      "first_name"=>"required|string|max:100",
      "last_name"=>"required|string|max:100",
      "email"=>"required|email|unique:candidates,email",
      "phone"=>"nullable|string|max:50",
      "languages"=>"array",
      "skills"=>"array",
      "summary"=>"nullable|string"
    ];
  }
}

?>