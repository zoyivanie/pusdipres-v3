<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        document.getElementsByTagName("html")[0].className += " js";
    </script>
    <link rel="stylesheet" href="{{ asset('timeline') }}/assets/css/style.css">
</head>

<body>
    <section class="cd-h-timeline js-cd-h-timeline margin-bottom-md">
        <div class="cd-h-timeline__container container" style="width: 100%">
            <div class="cd-h-timeline__dates">
                <div class="cd-h-timeline__line">
                    <ol>
                        @foreach ($timeline as $key => $item)
                            @if ($key == 0)
                                <li><a href="#0" data-date="{{ date('d/m/Y', strtotime($item->tanggal)) }}"
                                        class="cd-h-timeline__date cd-h-timeline__date--selected">

                                        @if ($item->format_tampilan == 'HH_BB_TTTT')
                                            {{ dateIndo($item->tanggal) }}
                                        @elseif ($item->format_tampilan == 'BB_TTTT')
                                            {{ monthYearIndo($item->tanggal) }}
                                        @else
                                            {{ yearIndo($item->tanggal) }}
                                        @endif

                                    </a>
                                </li>
                            @else
                                <li><a href="#0" data-date="{{ date('d/m/Y', strtotime($item->tanggal)) }}"
                                        class="cd-h-timeline__date">
                                        @if ($item->format_tampilan == 'HH_BB_TTTT')
                                            {{ dateIndo($item->tanggal) }}
                                        @elseif ($item->format_tampilan == 'BB_TTTT')
                                            {{ monthYearIndo($item->tanggal) }}
                                        @else
                                            {{ yearIndo($item->tanggal) }}
                                        @endif
                                    </a></li>
                            @endif
                        @endforeach
                        {{--                        
                        <li><a href="#0" data-date="28/02/2014" class="cd-h-timeline__date">28 Feb</a></li>
                        <li><a href="#0" data-date="20/04/2014" class="cd-h-timeline__date">20 Mar</a></li>
                        <li><a href="#0" data-date="20/05/2014" class="cd-h-timeline__date">20 May</a></li>
                        <li><a href="#0" data-date="09/07/2014" class="cd-h-timeline__date">09 Jul</a></li>
                        <li><a href="#0" data-date="30/08/2014" class="cd-h-timeline__date">30 Aug</a></li>
                        <li><a href="#0" data-date="15/09/2014" class="cd-h-timeline__date">15 Sep</a></li>
                        <li><a href="#0" data-date="01/11/2014" class="cd-h-timeline__date">01 Nov</a></li>
                        <li><a href="#0" data-date="10/12/2014" class="cd-h-timeline__date">10 Dec</a></li>
                        <li><a href="#0" data-date="19/01/2015" class="cd-h-timeline__date">29 Jan</a></li>
                        <li><a href="#0" data-date="03/03/2015" class="cd-h-timeline__date">3 Mar</a></li> --}}
                    </ol>

                    <span class="cd-h-timeline__filling-line" aria-hidden="true"></span>
                </div> <!-- .cd-h-timeline__line -->
            </div> <!-- .cd-h-timeline__dates -->

            <ul>
                <li><a href="#0"
                        class="text-replace cd-h-timeline__navigation cd-h-timeline__navigation--prev cd-h-timeline__navigation--inactive">Prev</a>
                </li>
                <li><a href="#0"
                        class="text-replace cd-h-timeline__navigation cd-h-timeline__navigation--next">Next</a></li>
            </ul>
        </div> <!-- .cd-h-timeline__container -->

        <div class="cd-h-timeline__events">
            <ol>
                @foreach ($timeline as $key => $item)
                    @if ($key == 0)
                        <li class="cd-h-timeline__event cd-h-timeline__event--selected text-component">
                            <div class="cd-h-timeline__event-content container">
                                <h2 class="cd-h-timeline__event-title">{{ $item->judul }}</h2>
                                <em class="cd-h-timeline__event-date">
                                    @if ($item->format_tampilan == 'HH_BB_TTTT')
                                        {{ dateIndo($item->tanggal) }}
                                    @elseif ($item->format_tampilan == 'BB_TTTT')
                                        {{ monthYearIndo($item->tanggal) }}
                                    @else
                                        {{ yearIndo($item->tanggal) }}
                                    @endif
                                </em>
                                <p class="cd-h-timeline__event-description color-contrast-medium">
                                    {!! $item->content !!}
                                </p>
                            </div>
                        </li>
                    @else
                        <li class="cd-h-timeline__event text-component">
                            <div class="cd-h-timeline__event-content container">
                                <h2 class="cd-h-timeline__event-title">{{ $item->judul }}</h2>
                                <em class="cd-h-timeline__event-date">
                                    @if ($item->format_tampilan == 'HH_BB_TTTT')
                                        {{ dateIndo($item->tanggal) }}
                                    @elseif ($item->format_tampilan == 'BB_TTTT')
                                        {{ monthYearIndo($item->tanggal) }}
                                    @else
                                        {{ yearIndo($item->tanggal) }}
                                    @endif
                                </em>
                                <p class="cd-h-timeline__event-description color-contrast-medium">
                                    {!! $item->content !!}
                                </p>
                            </div>
                        </li>
                    @endif
                @endforeach

            </ol>
        </div> <!-- .cd-h-timeline__events -->
    </section>
    <script src="{{ asset('timeline') }}/assets/js/util.js"></script> <!-- util functions included in the CodyHouse framework -->
    <script src="{{ asset('timeline') }}/assets/js/swipe-content.js"></script> <!-- A Vanilla JavaScript plugin to detect touch interactions -->
    <script src="{{ asset('timeline') }}/assets/js/main.js"></script>
</body>

</html>
