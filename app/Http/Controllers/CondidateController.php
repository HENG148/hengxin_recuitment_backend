<?php

namespace App\Http\Controllers;
use App\Models\Candidate;
use App\Http\Requests\StoreCandidateRequest;
use App\Http\Resource\CandidateResource;
use Illuminate\Http\Request;

class CandidateController extends Controller {
  public function index(Request $request ) {
    $q = Candidate::query();
    if($s = $request->query('search')) {
      $q->where(function($w) use ($s) {
        $w->where('first_name', 'like', "%$s%")
          ->orWhere('last_name', 'like', "%$s%")
          ->orWhere('email', 'like', "%$s%");
      });
    }
    if($skill = $request->query('skill')) {
      $q->whereJsonContants('skills', $skill);
    }
    return CandidateResource::collection($q->latest()->paginate(10));
  }

  public function store(StoreCandidateRequest $request)
}

?>