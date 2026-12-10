<?php
namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;
class AnalyticsController extends Controller {
 public function index() {
  $kpi=[
   'courses'=>Course::count(),
   'participants'=>Participant::count(),
   'enrollments'=>Enrollment::count(),
   'open_courses'=>Course::where('status','open')->count(),
   'registered'=>Enrollment::where('status','registered')->count(),
  ];
  $perCourse=Course::withCount('enrollments')->orderByDesc('enrollments_count')->take(10)->get();
  $trend=Enrollment::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as total')
   ->where('created_at','>=',now()->subMonths(5)->startOfMonth())
   ->groupBy('month')->orderBy('month')->get();
  return view('analytics.index',compact('kpi','perCourse','trend'));
 }
}