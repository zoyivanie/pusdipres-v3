@extends('front')

@section('custom-css')
    <style>
        #map {
            position: relative;
            z-index: 1;
        }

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

        .content-rig {
            max-height: 60vh;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .content-rig::-webkit-scrollbar {
            width: 8px;
        }

        .content-rig::-webkit-scrollbar-thumb {
            background-color: #888;
            border-radius: 4px;
        }

        .content-rig::-webkit-scrollbar-thumb:hover {
            background-color: #555;
        }

        .content-rig::-webkit-scrollbar-track {
            background-color: #f1f1f1;
            border-radius: 4px;
        }

        .sidebar-rig {
            width: 250px;
            margin-left: 30px;
            top: 160px;
            bottom: auto !important;
        }

        .sidebar-sumur {
            max-width: 250px;
            margin-right: 30px;
            top: 160px;
            bottom: auto !important;
        }

        @media (max-width: 1200px) {
            .sidebar-rig, .sidebar-sumur {
                top: 100px;
            }
        }

        @media (max-width: 600px) {
            .sidebar-rig, .sidebar-sumur {
                width: 200px;
                position: relative !important;
                margin-left: 20px !important;
                top: 85px;
            }

            .content-rig {
                max-height: 30vh;
            }
        }
    </style>
@endsection


@section('content')
    <div class="content-body">

        <div id="map" style="height: 100vh; width: 100%;">

        </div>

        <div class="card sidebar-sumur" id="sumurControl">
            <div class="card-body">
                <li class="row">
                    <div class="col-12 col-sm-12 mb-1">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="show_sumur">
                            <label class="form-check-label" id="label_show_sumur" for="show_sumur">Tampilkan Sumur</label>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 mb-1 inputan-sumur" style="display: none;">
                        <label class="form-label">Struktur</label>
                        <select name="struktur_id" id="struktur_id" class="form-select">
                            <option value="">--Pilih Struktur--</option>
                            @foreach ($struktur as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-12 mb-1 inputan-sumur" style="display: none;">
                        <label class="form-label">Field</label>
                        <select name="field_id" id="field_id" class="form-select">
                            <option value="">--Pilih Field--</option>
                            @foreach ($fields as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>

                </li>
            </div>
        </div>
            
        <div id="sidebar" class="card sidebar-rig" style="display:none">
            <div class="card-body">
                <h5 class="card-title d-flex justify-content-between" id="title">
                    <div>Data Rig</div>
                    <div class="d-flex justify-content-end">
                        <a href="javascript:void(0)" id="close-sidebar"><i class="fa fa-chevron-up"></i></a>
                    </div>
                </h5>
                <div class="content-rig">

                </div>
            </div>
        </div>

        <div id="btnShowSidebar" class="card sidebar-rig" style="display:none">
            <div class="card-body">
                <h5 class="card-title d-flex justify-content-between" id="title">
                    <div>Data Rig</div>
                    <div class="d-flex justify-content-end">
                        <a href="javascript:void(0)" id="close-sidebar"><i class="fa fa-chevron-down"></i></a>
                    </div>
                </h5>
            </div>
        </div>

        {{-- </div>
                </div>

                <!--/ security -->
            </div>
        </div> --}}

    </div>


    <div class="modal fade text-start" id="modalEdit" tabindex="-1" aria-labelledby="myModalLabeledt" aria-hidden="true">


    </div>

    <div id="backupEl"></div>
@endsection

@section('custom-js')
    <script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>
    <script>
        const socket = io('{{ env('SOCKET_URL') }}');
        var is_first_load = true;
        var MY_LAT = 0;
        var MY_LONG = 0;
        var sidebarEl = document.getElementById('sidebar');
        var btnShowSidebarEl = document.getElementById('btnShowSidebar');
        var sumurControlEl = document.getElementById('sumurControl');
        var dataSumur = [];



        function getMyLocation() {
            // get lat long
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var lat = position.coords.latitude;
                    var long = position.coords.longitude;
                    MY_LAT = lat;
                    MY_LONG = long;
                    // send to server

                });
            } else {
                alert("Geolocation is not supported by this browser.");
            }


        }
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

        function getHtmlStatus(status) {
            let html = '';
            switch (status) {
                case 'operation':
                    html = '<span class="badge bg-warning">SEDANG BEROPERASI</span>';
                    break;
                case 'available':
                    html = '<span class="badge bg-success">TERSEDIA</span>';
                    break;
                case 'drilling':
                    html = '<span class="badge bg-success">Drilling</span>';
                    break;
                case 'error':
                    html = '<span class="badge bg-danger">Error</span>';
                    break;
                default:
                    html = '<span class="badge bg-secondary">Unknown</span>';
                    break;
            }
            return html;
        }

        function addMapControl(map) {
            $('#sidebar').show();
            const boxsumur = document.getElementById('sumurControl');
            const boxcard = document.getElementById('sidebar');
            const boxbtn = document.getElementById('btnShowSidebar');
            map.controls[google.maps.ControlPosition.LEFT_BOTTOM].push(boxcard);
            map.controls[google.maps.ControlPosition.RIGHT_BOTTOM].push(boxsumur);
            map.controls[google.maps.ControlPosition.LEFT_BOTTOM].push(boxbtn);
        }


        function initMap(datas, additionalMarkers = []) {
            $('#btnShowSidebar').hide();
            map = new google.maps.Map($('#map')[0], {
                center: {
                    lat: -6.200000,
                    lng: 106.816666
                },
                zoom: 10,
                mapTypeControl: true,
                mapTypeControlOptions: {
                    position: google.maps.ControlPosition.BOTTOM_LEFT
                }
                // mapTypeId: google.maps.MapTypeId.SATELLITE
            });

            let markers = [];
            let bounds = new google.maps.LatLngBounds(); // Define bounds here
            var previousJmlSumur = 0;
            socket.on('locationUpdate', (data) => {
                markers.forEach(marker => marker.setMap(null));
                markers = [];

                // console.log(dataSumur.length);
                if (previousJmlSumur != dataSumur.length) {
                    if (Array.isArray(dataSumur) && dataSumur.length > 0) {

                        const icons = {
                            well: {
                                icon: '{{ getIconMarker('well') }}',
                            },
                        };
                        const features = dataSumur;

                        for (let i = 0; i < features.length; i++) {
                            // console.log(features[i]);
                            const iconImage = document.createElement("img");
                            iconImage.src = icons[features[i].type].icon;
                            iconImage.style.height = "50px"; // Set the desired height

                            // const marker = new google.maps.marker.AdvancedMarkerElement({
                            //     map,
                            //     position: features[i].position,
                            //     content: iconImage,
                            // });

                            let marker = new google.maps.Marker({
                                position: features[i].position,
                                map: map,
                                icon: {
                                    url: icons[features[i].type].icon,
                                    scaledSize: new google.maps.Size(50, 50)
                                }

                            });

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

                            new TextOverlay(features[i].position, features[i].well_name, map);

                            // Extend the bounds to include each marker's position
                            bounds.extend(features[i].position);

                            // click event
                            // marker.addListener("click", () => {
                            //     let id = features[i].id;
                            //     getDetail(id);
                            // });
                        }

                        // Adjust the map to fit the bounds of the markers
                        // if (!bounds.isEmpty()) {
                        //     map.fitBounds(bounds);
                        // }
                    }
                }

                // console.log(dataSumur);

                var sidebarHtml = '';


                data.forEach(location => {
                    sidebarHtml += `
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <h5>` + location.rig_name + `</h5>
                        </div>
                        <div class="col-md-12 mb-1">
                            ` + getHtmlStatus(location.status) + `
                        </div>
                        <div class="col-md-12">
                            <a href="https://www.google.com/maps/search/?api=1&query=` + location.latitude + `,` +
                        location.longitude + `" target="_blank" class="btn btn-sm btn-primary">Lihat Posisi Rig</a>
                        </div>
                    </div>
                    `;
                    // console.log(location);
                    // Create a new marker for each location
                    let marker = new google.maps.Marker({
                        position: {
                            lat: parseFloat(location.latitude),
                            lng: parseFloat(location.longitude)
                        },
                        map: map,
                        icon: {
                            url: location.icon_url,
                            scaledSize: new google.maps.Size(50, 50)
                        }

                    });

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
                    var overlay_rig = '';
                    if (location.status == 'operation') {
                        overlay_rig = location.rig_name + ' ' + '🛠️' + location.nama_sumur;
                    } else {
                        overlay_rig = location.rig_name;
                    }
                    new TextOverlay(marker.getPosition(), overlay_rig, map);

                    // add listener to marker
                    marker.addListener('click', function() {
                        map.panTo(marker.getPosition());

                        getDetailRig(location['rig_id']);
                    });

                    // Add the marker to the markers array
                    markers.push(marker);
                });



                $('.content-rig').html(sidebarHtml);
                // Pan to the last marker's location
                if (markers.length > 0) {
                    if (is_first_load) {
                        map.setCenter(markers[markers.length - 1].getPosition());
                        is_first_load = false;
                    }
                    // map.setCenter(markers[markers.length - 1].getPosition());
                    map.panTo({
                        lat: parseFloat(location.latitude),
                        lng: parseFloat(location.longitude)
                    });

                    // Animate marker to new position
                    animateMarker(marker, {
                        lat: parseFloat(location.latitude),
                        lng: parseFloat(location.longitude)
                    });

                    markers.push(marker);
                }


            });

            addMapControl(map);





        }

        function getDetailRig(id) {
            pageBlocking();
            $.ajax({
                url: '{{ route('detail-rig') }}',
                type: 'GET',
                data: {
                    id: id,
                    my_lat: MY_LAT,
                    my_long: MY_LONG
                },
                success: function(response) {
                    $.unblockUI();
                    $('#modalEdit').html(response);
                    $('#modalEdit').modal('show');
                }
            });
        }


        $(document).ready(function() {
            if (typeof google !== 'undefined' && google.maps) {
                // initMap();
            }


            $('#struktur_id').select2();
            $('#field_id').select2();


            $('#show_sumur').change(function() {
                const is_show = $(this).is(':checked');
                if (is_show) {
                    $('.inputan-sumur').show();
                    $('#label_show_sumur').text('Tampilkan');
                    // getDataSumur();
                } else {
                    window.location.reload();
                    $('.inputan-sumur').hide();
                    $('#label_show_sumur').text('Sembunyikan');
                }
                getDataSumur();
            });

            getMyLocation();
        });

        $('#close-sidebar').click(function() {
            $('#sidebar').hide();
            $('#btnShowSidebar').show();
        });

        $('#btnShowSidebar').click(function() {
            $('#sidebar').show();
            $('#btnShowSidebar').hide();
        });


        $('#struktur_id').change(function() {
            getDataSumur();
        });

        $('#field_id').change(function() {
            getDataSumur();
        });

        function getDataSumur() {
            const is_show = $('#show_sumur').is(':checked');
            if (is_show) {
                const struktur_id = $('#struktur_id').find(':selected').val();
                const field_id = $('#field_id').find(':selected').val();
                if (struktur_id != '' || field_id != '') {
                    pageBlocking();
                    $.ajax({
                        url: '{{ route('peta.sumur.get-data') }}',
                        type: 'GET',
                        data: {
                            field_id: field_id,
                            struktur_id: struktur_id,
                            well_name: '',
                        },
                        success: function(res) {
                            additionalMarkers = [];
                            $.each(res, function(index, value) {
                                additionalMarkers.push({
                                    position: new google.maps.LatLng(value.latitude, value
                                        .longitude),
                                    type: "well",
                                    id: value.id,
                                    well_name: value.well_name
                                })
                            });
                            dataSumur = additionalMarkers;
                            previousJmlSumur = res.length;

                            $.unblockUI();
                        },
                        error: function(err) {
                            console.log(err);
                        }
                    });
                } else {
                    dataSumur = [];
                    previousJmlSumur = 0;
                }
            }
        }



        function loadScript() {
            const script = document.createElement('script');
            script.src = `https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap`;
            script.async = true;
            script.defer = true;
            document.head.appendChild(script);
        }

        document.addEventListener('DOMContentLoaded', loadScript);
    </script>
@endsection
