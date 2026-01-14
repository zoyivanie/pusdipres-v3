@extends('master')

@section('custom-css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/katex.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/monokai-sublime.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/quill.snow.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/editors/quill/quill.bubble.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css2?family=Inconsolata&amp;family=Roboto+Slab&amp;family=Slabo+27px&amp;family=Sofia&amp;family=Ubuntu+Mono&amp;display=swap">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/css/core/menu/menu-types/horizontal-menu.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/plugins/forms/form-quill-editor.css">
@endsection

@section('title', 'Tentang Pusdipres')

{{-- @section('breadcrumb')
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Pameran Arsip</a></li>
    <li class="breadcrumb-item"><a href="javascript:void(0)" class="fw-bold">Pameran Virtual Arsip Presiden Soekarno</a></li>
@endsection --}}

@section('content')
    <div class="content-body">
        <section class="full-editor">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        {{-- <div class="card-header">
                            <h4 class="card-title">Iframe</h4>
                        </div> --}}
                        <div class="card-body">

                            <div class="row">
                                <div class="col-sm-12">
                                    {{-- <div id="full-wrapper">
                                        <div id="full-container">
                                            <div class="editor">
                                                {!! $data->iframe !!}
                                            </div>
                                        </div>
                                    </div> --}}
                                    <div class="form-group">
                                        <label for="iframe">Iframe</label>
                                        <textarea class="form-control mt-1" id="iframe" rows="10">{{ $data->iframe }}</textarea>
                                    </div>


                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="col-12 d-flex justify-content-end">

                                        <button type="button" id="btn-save"
                                            class="btn btn-primary mt-1 waves-effect waves-float waves-light">Simpan
                                            Perubahan
                                        </button>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('custom-js')
    <script src="{{ asset('assets') }}/app-assets/vendors/js/ui/jquery.sticky.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/editors/quill/katex.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/editors/quill/highlight.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/editors/quill/quill.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/forms/cleave/cleave.min.js"></script>
    <script>
        var Font = Quill.import('formats/font');
        Font.whitelist = ['sofia', 'slabo', 'roboto', 'inconsolata', 'ubuntu'];
        Quill.register(Font, true);
        var fullEditor = new Quill('#full-container .editor', {
            bounds: '#full-container .editor',
            modules: {
                formula: true,
                syntax: true,
                toolbar: [
                    [{
                            font: []
                        },
                        {
                            size: []
                        }
                    ],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{
                            color: []
                        },
                        {
                            background: []
                        }
                    ],
                    [{
                            script: 'super'
                        },
                        {
                            script: 'sub'
                        }
                    ],
                    [{
                            header: '1'
                        },
                        {
                            header: '2'
                        },
                        'blockquote',
                        'code-block'
                    ],
                    [{
                            list: 'ordered'
                        },
                        {
                            list: 'bullet'
                        },
                        {
                            indent: '-1'
                        },
                        {
                            indent: '+1'
                        }
                    ],
                    [
                        'direction',
                        {
                            align: []
                        }
                    ],
                    ['link', 'image', 'video', 'formula'],
                    ['clean']
                ]
            },
            theme: 'snow'
        });

        // get content
        $('#btn-save').on('click', function() {
            var html = $('#iframe').val();
            $.ajax({
                url: "{{ route('pameran-arsip.pameran-virtual.update') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    iframe: html
                },
                success: function(response) {
                    if (response.status == 'success') {
                        Swal.fire({
                            title: 'Berhasil',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                }
            });
        });
    </script>
@endsection
