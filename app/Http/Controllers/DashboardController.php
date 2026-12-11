<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request){
        $query = JobVacancy::query();

        if($request->filled("search")){
            $search = $request->input("search");

            $query->where(function($query) use ($search){
                $query->where("title", "like", "%" . $search . "%")
                ->orWhere("location", "like", "%" . $search . "%")
                ->orWhereHas("company", function($query) use ($search){
                    $query->where("name", "like", "%" . $search . "%");
                });
            });
        }

        if($request->has("filter")){
            $query->where("type", $request->filter);
        }

        $jobs = $query->latest()->paginate(10)->withQueryString();

        return view("dashboard", compact("jobs"));
    }
}
