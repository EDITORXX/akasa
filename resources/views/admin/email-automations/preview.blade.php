@extends('layouts.app')

@section('title', 'Preview Email Automation - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Email Preview: {{ $automation->automation_name }}</h2>
                <a href="{{ route('admin.email-automations.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Automations
                </a>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <strong>Subject:</strong> {{ $content['subject'] }}
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Header Image -->
                    @if($template->header_image)
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/' . $template->header_image) }}" alt="Header" style="max-width: 100%; height: auto;">
                        </div>
                    @endif

                    <!-- Body Content -->
                    <div class="email-preview-body mb-4">
                        {!! $content['body'] !!}
                    </div>

                    <!-- Footer -->
                    @if($template->footer_text || $template->footer_image)
                        <div class="border-top pt-4 mt-4">
                            @if($template->footer_text)
                                <p class="text-muted small mb-2">{!! nl2br(e($content['footer_text'])) !!}</p>
                            @endif
                            @if($template->footer_image)
                                <div class="text-center">
                                    <img src="{{ asset('storage/' . $template->footer_image) }}" alt="Footer" style="max-width: 100%; height: auto;">
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="mt-4">
                        <h6>Variables Used:</h6>
                        <ul>
                            @if($template->variables)
                                @foreach($template->variables as $variable)
                                    <li><code>{!! '{{' . $variable . '}}' !!}</code></li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

