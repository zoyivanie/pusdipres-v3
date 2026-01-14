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
        @if ($is_temp)
            <div class="alert alert-primary p-2" role="alert">
                <h4 class="alert-primary "><i class="fa-solid fa-circle-info"></i> Perhatian </h4>
                <div class="alert-body">
                    Anda memiliki reservasi yang belum selesai, silahkan selesaikan terlebih dahulu dengan mengklik tombol
                    <a class="fw-bolder text-underline" href="{{ route('availability-rig.summary') }}"> <u> Lanjutkan
                            Reservasi </u></a>
                </div>
            </div>
        @endif
        <div class="row">
            <div class="col-md-4 col-xs-12 col-sm-6">
                <div class="card" id="cardSumur">
                    <div class="card-header">
                        <h4 class="card-title">Masukkan Informasi Sumur</h4>

                    </div>
                    <div class="card-body">
                        <form action="" method="POST" id="formSumur">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Masukkan Nama Sumur</label>
                                <select name="well_id" id="well_id" class="form-select">


                                </select>
                            </div>
                            <div class="form-group mt-1">
                                <label class="form-label">Kedalaman Sumur (M)</label>
                                <input type="number" class="form-control" name="kedalaman_sumur" id="kedalaman_sumur"
                                    placeholder="Kedalaman Sumur">
                            </div>
                            <div class="form-group mt-1">
                                <label class="form-label">Tanggal Mulai - Selesai</label>
                                <input type="text" id="fp-range" class="form-control flatpickr-range" name="tanggal"
                                    placeholder="YYYY-MM-DD to YYYY-MM-DD" />
                            </div>
                            <div class="form-group mt-1">
                                <label class="form-label">Estimasi hari Pekerjaan sumur</label>
                                <input type="number" class="form-control" id="hari_pekerjaan" name="hari_pekerjaan"
                                    placeholder="Estimasi hari Pekerjaan sumur">
                            </div>
                            <div class="form-group mt-1">
                                <label class="form-label">Rig Rating yang dibutuhkan (HP)</label>
                                <input type="number" class="form-control" name="rig_rating" id="rig_rating" readonly
                                    placeholder="Rig Rating yang dibutuhkan">

                            </div>
                            <div class="form-group mt-1">
                                <label class="form-label">Jenis Pekerjaan</label>
                                <select name="jenis_pekerjaan" class="form-select">
                                    <option value="">Pilih</option>
                                    <option value="WO">WO</option>
                                    <option value="WS">WS</option>
                                    <option value="WI">WI</option>

                                </select>
                            </div>
                            <div class="form-group mt-1">
                                <button type="submit" id="btn-cari" class="btn btn-primary w-100">Cari Rig</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
            <div class="col-md-8 col-xs-12 col-sm-6">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="card-title mb-0">Filter</h4>
                            </div>
                        </div>

                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-select" id="filter_by" name="filter_by" required>
                                        <option value="jarak">Jarak</option>
                                        <option value="biaya">Biaya</option>
                                        <option value="waktu">Ketersediaan Waktu</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <select class="form-select" id="type" name="type" required>
                                        <option value="asc">Paling Rendah</option>
                                        <option value="desc">Paling Tinggi</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="peralatan" id="peralatan"
                                        placeholder="Peralatan...">
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="form-group d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary w-100" id="filter">Filter</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="list-rig"></div>
                {{-- <div id="map" style="height: 100vh; width: 100%;position: relative;">

                </div> --}}
            </div>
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
                {{-- <div class="modal-footer">
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div> --}}
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalJadwal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Jadwal Rig</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="gant-container"></div>
                </div>
                {{-- <div class="modal-footer">
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div> --}}
            </div>
        </div>
    </div>
@endsection

@section('custom-js')
    <script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script src="https://code.highcharts.com/gantt/modules/gantt.js"></script>
    <script src="https://code.highcharts.com/modules/accessibility.js"></script>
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
            console.log(data);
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

            // add overlay for distance and duration center of polyline
            var center = new google.maps.LatLngBounds();
            for (var i = 0; i < pathCoordinates.length; i++) {
                center.extend(pathCoordinates[i]);
            }

            var centerPoint = center.getCenter();
            var distance = data.distance;
            var duration = data.duration;
            var aktual = data.waktu_tempuh_aktual;

            var overlay = new TextOverlay(centerPoint, 'Jarak : ' + distance + '<br> Durasi google maps : ' + duration +
                '<br> Waktu Tempuh Aktual : ' + aktual.toFixed(2) + ' Jam', map);
           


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
                    // min date is today
                    minDate: 'today',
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
                message: '<div class="d-flex justify-content-center align-items-center"><p class="me-10 mb-0">Mohon menunggu...</p><div class="spinner-grow spinner-grow-sm text-white" role="status"></div> </div>',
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
            if ($('#peralatan').val() != '') {
                addForm.append('<input type="hidden" name="peralatan" value="' + $('#peralatan').val() + '">');
            } else {
                addForm.append('<input type="hidden" name="peralatan" value="">');
            }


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

        function showJadwal(o) {
            var rig_id = $(o).attr('data-id');
            $.ajax({
                url: '{{ route('master.rig.gantt') }}',
                type: 'get',
                data: {
                    'rig_id': rig_id
                },
                beforeSend: function() {
                    pageBlocking();
                },
                success: function(response) {
                    $('#modalJadwal').modal('show');
                    var data = response.gantData;
                    var series = [];
                    $.each(data, function(i, v) {

                        series.push({
                            name: v.name,
                            start: convertToUTC(v.start),
                            end: convertToUTC(v.end),
                        });

                    });
                    Highcharts.ganttChart('gant-container', {
                        title: {
                            text: response.rig.rig_name
                        },

                        xAxis: [{
                            min: convertToUTC(response.startDate),
                            max: convertToUTC(response.endDate),
                            // lalabels: {
                            //     format: '{value:%Y-%m-%d}' // Change week labels to date labels
                            // },
                            // dateTimeLabelFormats: {
                            //     week: '%Y-%m-%d' // Format for week labels
                            // }
                        }],

                        series: [{
                            name: response.rig.rig_name,
                            data: series
                        }],
                        accessibility: {
                            enabled: true // Enable accessibility features
                        }
                    });

                },
                error: function(xhr) {
                    console.log(xhr);
                },
                complete: function() {
                    $.unblockUI();
                }
            });
            $('#modalJadwal').modal('show');

        }

        function convertToUTC(dateString) {
            var dateParts = dateString.split('-');
            var year = parseInt(dateParts[0], 10);
            var month = parseInt(dateParts[1], 10) - 1; // Month is zero-based in Date.UTC
            var day = parseInt(dateParts[2], 10);
            return Date.UTC(year, month, day);
        }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap" async
        defer></script>
@endsection
