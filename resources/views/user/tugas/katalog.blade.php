@extends('layout.user')

@section('title', 'Katalog Tugas - Sistem TaskList')

@section('content')
	<!-- START SECTION TOP -->
	<section class="bg-dark text-white py-5">
		<div class="container">
			<div class="col-lg-10 offset-lg-1 text-center">
                <h1 class="fw-bold">Katalog Tugas</h1>
                <ul class="list-inline mb-0">
                    <li class="list-inline-item"><a href="{{ route('user.beranda') }}" class="text-decoration-none text-info">Home</a></li>
                    <li class="list-inline-item text-white-50">/ Katalog Tugas</li>
                </ul>
			</div>
		</div>
	</section>	
	<!-- END SECTION TOP -->
	
	<!-- START KATALOG TUGAS  -->
	<section class="py-5">
		<div class="container">			
			<div class="row g-4">
				@forelse ($tugas as $item)
					<div class="col-lg-4 col-sm-6 col-xs-12">
						<div class="card h-100 shadow-sm p-4">
							<span class="badge bg-primary align-self-start mb-2">{{ $item->kategori->nama_kategori ?? 'Umum' }}</span>
							<h4 class="fw-bold">{{ $item->nama_tugas }}</h4>
							<p> <i class="bi bi-card-text me-1"></i> {{ $item->deskripsi }}</p>
							<p> <i class="bi bi-calendar-event me-1"></i> {{ $item->deadline }}</p>
						</div>
					</div><!-- END COL -->
				@empty
					<div class="col-12 text-center">
						<p>Belum ada tugas pada katalog.</p>
					</div>
				@endforelse
			</div><!--- END ROW -->
		</div><!--- END CONTAINER -->		
	</section>
	<!-- END KATALOG TUGAS -->
@endsection
