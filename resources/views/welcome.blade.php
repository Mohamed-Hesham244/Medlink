@extends('layouts.main')

@section('content')
       <main class="page-content">
            <!-- 1. USER WELCOME BANNER (WELCOME TO LOGGED-IN USER) -->
            <div class="card p-4 mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, rgba(13, 148, 136, 0.12), rgba(2, 132, 199, 0.08)); border-right: 5px solid var(--primary-color) !important;">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle text-white p-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
                            <i class="bi bi-person-heart fs-3"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h3 class="fw-bold mb-0 text-primary" id="welcomeUserName">مرحباً بك، د. {{ Auth::user()->name }}!</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
@endsection