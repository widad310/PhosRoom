@extends('layouts.user')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0"
                 style="background: rgba(255, 255, 255, 0.12);
                        backdrop-filter: blur(6px);
                        border-radius: 14px;
                        border: 1px solid rgba(255, 255, 255, 0.15);">
                
                <div class="card-header text-black"
                     style="background: rgba(40, 167, 69, 0.2); /* vert transparent */
                            backdrop-filter: blur(6px);
                            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
                            font-weight: 600;
                            font-size: 1.1rem;">
                    <h5 class="card-title">{{ __('messages.feedback_title') }}</h5>
                </div>

                <div class="card-body text-black">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('users.feedback.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name">{{ __('messages.feedback_name') }}</label>
                            <input type="text" name="name" id="name" 
                                   placeholder="{{ __('messages.feedback_placeholder_name') }}" 
                                   value="{{ old('name') }}" 
                                   class="form-control" />
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email">{{ __('messages.feedback_email') }}</label>
                            <input type="email" name="email" id="email" 
                                   placeholder="{{ __('messages.feedback_placeholder_email') }}" 
                                   value="{{ old('email') }}" 
                                   class="form-control" />
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label>{{ __('messages.feedback_note') }}</label>
                            <div class="star-rating d-flex flex-row-reverse justify-content-start">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} />
                                    <label for="star{{ $i }}" title="{{ $i }} étoile{{ $i > 1 ? 's' : '' }}" aria-label="{{ $i }} étoile{{ $i > 1 ? 's' : '' }}">&#9733;</label>
                                @endfor
                            </div>
                            @error('rating')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="message">{{ __('messages.feedback_message') }}</label>
                            <textarea name="message" id="message" 
                                      placeholder="{{ __('messages.feedback_placeholder_message') }}" 
                                      class="form-control" 
                                      rows="4">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-paper-plane"></i> {{ __('messages.feedback_submit') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .star-rating {
        direction: rtl;
    }

    .star-rating input[type="radio"] {
        display: none;
    }

    .star-rating label {
        font-size: 2rem;
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s;
        padding: 0 2px;
    }

    .star-rating input[type="radio"]:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #28a745; /* vert OCP au lieu de jaune */
    }

    .form-control, textarea {
        background-color: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(2px);
        border: 1px solid rgba(0, 0, 0, 0.1);
        color: #000;
    }

    .form-control::placeholder {
        color: #555;
    }
</style>
@endsection
