@extends('layouts.app')
@section('title','Advanced Analytics')
@section('content')
<div class="container py-4"><h2 class="fw-bold">Advanced Analytics Dashboard</h2><p class="text-muted">Data dihitung langsung dari database KursusKu.</p>
<div class="row g-3 mb-4">
@foreach([['Total Kursus',$kpi['courses']],['Total Participant',$kpi['participants']],['Total Enrollment',$kpi['enrollments']],['Kursus Dibuka',$kpi['open_courses']],['Pendaftaran Registered',$kpi['registered']]] as $item)
<div class="col-md"><div class="card border-0 shadow-sm h-100"><div class="card-body"><small>{{ $item[0] }}</small><h2>{{ $item[1] }}</h2></div></div></div>
@endforeach
</div><div class="row g-4"><div class="col-lg-6"><div class="card border-0 shadow-sm"><div class="card-body"><h5>Enrollment per Course</h5><p class="text-muted small">Membandingkan jumlah pendaftaran setiap kursus.</p><canvas id="courseChart"></canvas></div></div></div>
<div class="col-lg-6"><div class="card border-0 shadow-sm"><div class="card-body"><h5>Trend Enrollment</h5><p class="text-muted small">Perubahan jumlah pendaftaran per bulan.</p><canvas id="trendChart"></canvas></div></div></div></div></div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('courseChart'),{type:'bar',data:{labels:@json($perCourse->pluck('name')),datasets:[{label:'Enrollment',data:@json($perCourse->pluck('enrollments_count'))}]},options:{responsive:true,scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
new Chart(document.getElementById('trendChart'),{type:'line',data:{labels:@json($trend->pluck('month')),datasets:[{label:'Enrollment per bulan',data:@json($trend->pluck('total')),tension:.3}]},options:{responsive:true,scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
</script>
@endpush