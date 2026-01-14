@extends('front')

@section('custom-css')
    <style>
        .custom-marker {
            width: 20px;
            height: 20px;
            background-color: red;
            border-radius: 50%;
            transition: transform 0.5s ease;
        }

        .custom-marker.animate {
            transform: scale(1.5);
        }
    </style>
@endsection


@section('content')
    <div class="content-body">
        <div class="row">
            @foreach ($reservasi as $item)
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <span>{{ $item->rig->rig_name }}</span>
                                <span>{{ dateTimeIndo($item->tanggal_reservasi) }}</span>
                            </div>
                            <div class="d-flex align-items-end mt-1 pt-25">
                                <div class="row">
                                    <div class="col-4">
                                        @php
                                            $poto =
                                                $item->rig->photo == null
                                                    ? url('no-image.png')
                                                    : url('rig/' . $item->rig->photo);

                                        @endphp
                                        <img class="img-fluid rounded mb-75 w-100"
                                            style="max-height: 150px;object-fit: cover" src="{{ $poto }}"
                                            alt="avatar img">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h5 class="fw-bolder">{{ $item->sumur->well_name }}</h5>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-6 fw-bold">
                                                        Jarak
                                                    </div>
                                                    <div class="col-md-6">
                                                        {{ $item->jarak->distance }}
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 fw-bold">
                                                        Estimasi
                                                    </div>
                                                    <div class="col-md-6">
                                                        {{ $item->jarak->waktu_tempuh_aktual }} Jam
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-12">
                                                <span
                                                    class="badge mt-2 badge-glow bg-{{ getStatusReservasi($item->status)['color'] }}">{{ getStatusReservasi($item->status)['name'] }}</span>

                                            </div>
                                            <div class="col-md-12">

                                                <a href="{{ route('reservasi.detail', Crypt::encrypt($item->id)) }}"
                                                    class="btn btn-secondary float-end mt-1 btn-sm">Detail</a>
                                                @if ($item->status == 'open')
                                                    <a href="javascript:void(0)" onclick="cancelReservasi(this)" data-id="{{ Crypt::encrypt($item->id) }}"
                                                        class="btn btn-danger float-end mt-1 btn-sm mx-1">Batalkan</a>
                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            @if (count($reservasi) == 0)
                <div class="alert alert-warning" role="alert">
                    <h4 class="alert-heading">Data Reservasi Tidak Ditemukan</h4>
                    <div class="alert-body">
                        Silahkan lakukan reservasi rig terlebih dahulu di menu "Cari Ketersediaan Rig"
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="modalPreview" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Preview Rute</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="map" style="height: 600px; width: 100%;position: relative;">

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
    <script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>
    <script>
        const socket = io('{{ env('SOCKET_URL') }}');
        var is_first_load = true;



        let map, marker;

        function animateMarker(marker, newPosition) {
            const duration = 1000; // 1 second
            const frames = 60; // 60 frames per second
            const interval = duration / frames;
            const deltaLat = (newPosition.lat - marker.getPosition().lat()) / frames;
            const deltaLng = (newPosition.lng - marker.getPosition().lng()) / frames;

            let frame = 0;
            const animate = () => {
                if (frame < frames) {
                    marker.setPosition({
                        lat: marker.getPosition().lat() + deltaLat,
                        lng: marker.getPosition().lng() + deltaLng
                    });
                    frame++;
                    setTimeout(animate, interval);
                } else {
                    marker.setPosition(newPosition);
                }
            };
            animate();
        }


        function initMap(data) {
            // console.log(data);
            map = new google.maps.Map($('#map')[0], {
                center: {
                    lat: -6.200000,
                    lng: 106.816666
                },
                zoom: 10,
                // mapTypeId: google.maps.MapTypeId.SATELLITE
            });
            var dataP = data.polyline;
            var pathCoordinates = dataP.map(function(point) {
                return {
                    lat: point.lat,
                    lng: point.lng
                };
            });

            // Create a polyline using the Google Maps API
            var polyline = new google.maps.Polyline({
                path: pathCoordinates,
                geodesic: true,
                strokeColor: data.rig.color,
                strokeOpacity: 2.0,
                strokeWeight: 5
            });

            // Add the polyline to the map
            polyline.setMap(map);

            var bounds = new google.maps.LatLngBounds();
            for (var i = 0; i < pathCoordinates.length; i++) {
                bounds.extend(pathCoordinates[i]);
            }

            map.fitBounds(bounds);


            const TextOverlay = function(position, text, map) {
                this.position = position;
                this.text = text;
                this.map = map;
                this.div = null;
                this.setMap(map);
            };

            TextOverlay.prototype = new google.maps.OverlayView();

            TextOverlay.prototype.onAdd = function() {
                const div = document.createElement('div');
                div.style.border = '1px solid black';
                div.style.backgroundColor = 'white';
                div.style.padding = '2px';
                div.style.position = 'absolute';
                div.style.transform = 'translate(-50%, -50%)';
                div.style.zIndex = '1000'; // Ensure the overlay is in front
                div.innerHTML = this.text;
                this.div = div;

                const panes = this.getPanes();
                panes.overlayLayer.appendChild(div);
            };

            TextOverlay.prototype.draw = function() {
                var overlayProjection = this.getProjection();
                var position = overlayProjection.fromLatLngToDivPixel(this.position);
                var div = this.div;
                div.style.left = position.x + "px";
                div.style.top = position.y + "px";
            };

            TextOverlay.prototype.onRemove = function() {
                this.div.parentNode.removeChild(this.div);
                this.div = null;
            };

            // Add custom marker for rig position
            // console.log(data.rigPos);
            var rigMarker = new google.maps.Marker({
                position: {
                    lat: parseFloat(data.rigPos.lat),
                    lng: parseFloat(data.rigPos.long)
                },
                map: map,
                icon: {
                    url: '{{ getIconMarker('rig-moving') }}',
                    scaledSize: new google.maps.Size(50, 50)
                },
            });

            new TextOverlay(new google.maps.LatLng(parseFloat(data.rigPos.lat), parseFloat(data.rigPos.long)), data.rig
                .rig_name, map);

            // Add custom marker for well position
            var wellMarker = new google.maps.Marker({
                position: {
                    lat: parseFloat(data.sumur.latitude),
                    lng: parseFloat(data.sumur.longitude)
                },
                map: map,
                icon: {
                    url: '{{ getIconMarker('well') }}',
                    scaledSize: new google.maps.Size(50, 50)
                },
            });

            new TextOverlay(new google.maps.LatLng(parseFloat(data.sumur.latitude), parseFloat(data.sumur.longitude)),
                data.sumur.well_name, map);

        }

        function reservasiRig(obj) {
            var rig_id = $(obj).attr('id');
            var form = $('#formSumur');
            form.append('<input type="hidden" name="rig_id" value="' + rig_id + '">');

            // confirm reservasi

            Swal.fire({
                title: 'Apakah anda yakin ingin reservasi rig ini?',
                text: "Pastikan data yang anda masukkan sudah benar",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: `Ya`,
                cancelButtonText: `Tidak`,
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('availability-rig.reservasi') }}',
                        type: 'POST',
                        data: form.serialize(),
                        beforeSend: function() {
                            pageBlocking();
                        },
                        success: function(response) {
                            window.location.href = '{{ route('availability-rig.summary') }}';
                        },
                        error: function(xhr) {
                            console.log(xhr);
                            toastr.error('Terjadi kesalahan, silahkan coba lagi');
                        },
                        complete: function() {
                            $.unblockUI();
                        }
                    });
                }
            });



        }


        $(document).ready(function() {
            if (typeof google !== 'undefined' && google.maps) {
                // initMap();
            }

            addFormValidation();
            var select2Ajax = $('#well_id');
            select2Ajax.wrap('<div class="position-relative"></div>').select2({
                dropdownParent: select2Ajax.parent(),
                ajax: {
                    url: '{{ route('availability-rig.get-sumur') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        console.log(data); // Debugging: Check the structure of the response
                        return {
                            results: data.data.map(function(item) {
                                return {
                                    id: item.id,
                                    text: item
                                        .text // Ensure this matches the field name in the server response
                                };
                            })
                        };
                    },
                    cache: true
                },
                placeholder: 'Pilih Sumur',
                minimumInputLength: 3,
                allowClear: true
            });


            var rangePickr = $('#fp-range');
            if (rangePickr.length) {
                rangePickr.flatpickr({
                    mode: 'range',
                });
            }

            $('#fp-range').on('change', function() {
                // split the value of the input by ' to ' and store in an array
                var dates = $(this).val().split(' to ');
                if (dates.length < 2) {
                    return;
                }
                var startDate = dates[0];
                var endDate = dates[1];

                // convert range to days
                var start = new Date(startDate);
                var end = new Date(endDate);

                var diffTime = Math.abs(end - start);
                var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                $('#hari_pekerjaan').val(diffDays);

            });

            $('#kedalaman_sumur').on('keyup', debounce(function() {
                const kedalaman_sumur = $(this).val();
                $.ajax({
                    url: '{{ route('availability-rig.get-rating') }}',
                    type: 'GET',
                    data: {
                        kedalaman_sumur: kedalaman_sumur
                    },
                    success: function(response) {
                        $('#rig_rating').val(response.data);
                    }
                });
            }, 500));


            $('#field_id').select2();
        });

        function debounce(func, wait) {
            let timeout;
            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        function blockCard(el_name) {
            var cardSection = $('#' + el_name);
            cardSection.block({
                message: '<div class="d-flex justify-content-center align-items-center"><p class="me-50 mb-0">Please wait...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
                css: {
                    backgroundColor: 'transparent',
                    color: '#fff',
                    border: '0'
                },
                overlayCSS: {
                    opacity: 0.5
                }
            });
        }


        $('#filter').on('click', function() {
            getList();
        });

        function previewRute(obj) {
            var rig_id = $(obj).attr('id');
            var card_id = 'box_rig_' + $(obj).attr('data-card-id');
            var form = $('#formSumur');
            form.append('<input type="hidden" name="rig_id" value="' + rig_id + '">');

            $.ajax({
                url: '{{ route('availability-rig.preview-rute') }}',
                type: 'POST',
                data: form.serialize(),
                beforeSend: function() {
                    pageBlocking();
                },
                success: function(response) {
                    // console.log(response);
                    initMap(response);
                    $('#modalPreview').modal('show');
                },
                error: function(xhr) {
                    console.log(xhr);
                    toastr.error('Terjadi kesalahan, silahkan coba lagi');
                },
                complete: function() {
                    $.unblockUI();
                }
            });
        }

        function getList() {
            var filter_by = $('#filter_by').val();
            var type = $('#type').val();

            var addForm = $('#formSumur');
            // add data to form
            addForm.append('<input type="hidden" name="filter_by" value="' + filter_by + '">');
            addForm.append('<input type="hidden" name="type" value="' + type + '">');


            $.ajax({
                url: '{{ route('availability-rig.search-rig') }}',
                type: 'POST',
                data: addForm.serialize(),
                beforeSend: function() {
                    blockCard('cardSumur');
                },
                success: function(response) {
                    // console.log(response);
                    $('#list-rig').html(response);


                },
                error: function(xhr) {
                    console.log(xhr);
                    toastr.error('Terjadi kesalahan, silahkan coba lagi');
                },
                complete: function() {
                    $('#cardSumur').unblock();
                }
            });
        }



        function addFormValidation() {
            jQuery.validator.addMethod("noSpace", function(value, element) {
                return value == '' || value.trim().length != 0;
            }, "Route tidak boleh ada spasi");
            let addForm = $('#formSumur');
            addForm.validate({
                rules: {
                    well_id: {
                        required: true
                    },
                    kedalaman_sumur: {
                        required: true
                    },
                    tanggal: {
                        required: true
                    },
                    hari_pekerjaan: {
                        required: true
                    },
                    rig_rating: {
                        required: true
                    },
                    jenis_pekerjaan: {
                        required: true
                    }
                },
                messages: {
                    well_id: {
                        required: 'Pilih Sumur'
                    },
                    kedalaman_sumur: {
                        required: 'Kedalaman Sumur harus diisi'
                    },
                    tanggal: {
                        required: 'Tanggal harus diisi'
                    },
                    hari_pekerjaan: {
                        required: 'Estimasi hari pekerjaan harus diisi'
                    },
                    rig_rating: {
                        required: 'Rig Rating harus diisi'
                    },
                    jenis_pekerjaan: {
                        required: 'Jenis Pekerjaan harus diisi'
                    }
                },
            });

            addForm.on('submit', function(e) {
                e.preventDefault();
                if (addForm.valid()) {
                    getList();
                }
            });
        }

        function cancelReservasi(obj) {
            let id = $(obj).attr('data-id');
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Anda tidak akan dapat mengembalikan data ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    pageBlocking();
                    $.ajax({
                        type: 'get',
                        url: '{{ route('reservasi.cancel') }}',
                        data: {
                            id: id
                        },
                        success: function(res) {
                            Swal.fire(
                                'Dibatalkan!',
                                'Reservasi berhasil dibatalkan.',
                                'success'
                            );
                            setTimeout(function(){
                                location.reload();
                            }, 2000);
                        },
                        error: function(xhr) {
                            console.log(xhr);
                            Swal.fire(
                                'Terjadi kesalahan, silakan coba lagi!',
                                '',
                                'error'
                            )
                        },
                    });
                    $.unblockUI();
                }
            })
        }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async
        defer></script>
@endsection
