@extends('partials.main')
@section('content')
    @php $h = $document->histories; @endphp
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-folder-search"></i>
                </span> Detail Document
            </h3>
        </div>

        <div class="row">
            <div class="col-md-5 mb-3 mb-md-0">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title mb-3">Informasi Dokumen</div>
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th style="width: 40%">Document ID</th>
                                <td>{{ $document->id_document }}</td>
                            </tr>
                            <tr>
                                <th>Document Name</th>
                                <td>{{ $document->name }}</td>
                            </tr>
                            <tr>
                                <th>Departement</th>
                                <td>{{ $document->departement?->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Original Document</th>
                                <td>
                                    <span class="badge {{ $document->original_document ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $document->original_document ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Copy Document</th>
                                <td>
                                    <span class="badge {{ $document->copy_document ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $document->copy_document ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Added By</th>
                                <td>{{ $document->addedBy?->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $document->created_at?->format('d-m-Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title mb-3">Document Details</div>
                        <table class="table table-borderless mb-3">
                            <tr>
                                <th style="width: 40%">Penerbit</th>
                                <td>{{ $h?->issuer ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Certificate Number</th>
                                <td>{{ $h?->certificate_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Document Date</th>
                                <td>{{ $h?->document_date?->format('d-m-Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Masa Berlaku</th>
                                <td>
                                    @if ($h?->validity_period)
                                        {{ $h->validity_period }} {{ $h->validity_unit }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Due Date</th>
                                <td>{{ $h?->due_date?->format('d-m-Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Reminder</th>
                                <td>{{ $h?->reminder?->format('d-m-Y') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated</th>
                                <td>{{ $h?->updated_at?->format('d-m-Y H:i') ?? '-' }}</td>
                            </tr>
                        </table>

                        <div class="d-flex flex-column flex-sm-row justify-content-start gap-3 mt-2">
                            <a href="{{ route('documents.index') }}" class="btn btn-light">Kembali</a>
                        </div>
                        {{-- <a href="{{ route('documents.edit', $document->id_document) }}" class="btn btn-warning">Edit</a> --}}

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
