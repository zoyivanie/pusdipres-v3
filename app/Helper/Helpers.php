<?php

use App\Models\AppMenu;
use App\Models\AppMenuFe;
use App\Models\CmsFooter;
use App\Models\CmsLogo;
use App\Models\Land;
use App\Models\MenuPermission;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Models\PresidenPedia;
use App\Models\RolePermission;
use App\Models\SettingIcon;
use App\Models\Visitor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;

use Illuminate\Support\Str;
use Org_Heigl\Ghostscript\Ghostscript;

if (!function_exists('appMenu')) {
    function appMenu()
    {
        $menu = AppMenu::whereHas('menuRole', function ($query) {
            $query->where('role_id', auth()->user()->roles[0]->id);
        })->where('is_active', 1)->whereNull('parent_id')->orderBy('sort', 'asc')->get();
        return $menu;
    }
}

if (!function_exists('menuActive')) {
    function menuActive()
    {

        $menu = AppMenu::where('route_name', Route::currentRouteName())->first();
        return $menu;
    }
}

if (!function_exists('getInitialName')) {
    function getInitialName($name)
    {
        $name = explode(' ', $name);
        $initial = '';
        foreach ($name as $n) {
            $initial .= $n[0];
        }
        return $initial;
    }
}

if (!function_exists('updatePermissionRoutes')) {
    function updatePermissionRoutes()
    {
        $routes = Route::getRoutes()->getRoutes();
        // dd($route->getAction()['middleware']['0']);
        foreach ($routes as $route) {
            dump($route->getAction()['middleware']);
            if ($route->getName() != '' && in_array("auth", $route->getAction()['middleware'])) {
                $permission = Permission::where('name', $route->getName())->first();
                if (is_null($permission)) {
                    Permission::create(['name' => $route->getName()]);
                }
            }
        }
    }
}

if (!function_exists('havePermission')) {
    function havePermission($menuId, $permissionId)
    {
        $menuRole = MenuPermission::where('menu_id', $menuId)->where('permission_id', $permissionId)->count();
        return $menuRole;
    }
}

if (!function_exists('dateTimeIndo')) {
    function dateTimeIndo($tanggal)
    {
        try {
            $bulan = [
                1 => 'Januari',
                'Februari',
                'Maret',
                'April',
                'Mei',
                'Juni',
                'Juli',
                'Agustus',
                'September',
                'Oktober',
                'November',
                'Desember',
            ];
            $pecahkan = explode('-', $tanggal);

            $pecahkan_2 = explode(' ', $pecahkan[2]);

            $pecahkan_3 =  explode(':', $pecahkan_2[1]);

            // dd($pecahkan_3);
            return  $pecahkan_2[0] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0] . ' - ' . $pecahkan_3[0] . ':' . $pecahkan_3[1];
        } catch (\Throwable $th) {
            return '-';
        }
    }
}
if (!function_exists('dateIndo')) {
    function dateIndo($tanggal)
    {
        $bulan = [
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];
        $pecahkan = explode('-', $tanggal);

        try {
            $res =  $pecahkan[2] . ' ' . $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
        } catch (\Throwable $th) {
            $res = '-';
        }

        return $res;
    }
}
if (!function_exists('monthYearIndo')) {
    function monthYearIndo($tanggal)
    {
        // conver from 2021-01-01 to Januari 2021
        $bulan = [
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
        ];

        $pecahkan = explode('-', $tanggal);

        try {
            $res =  $bulan[(int) $pecahkan[1]] . ' ' . $pecahkan[0];
        } catch (\Throwable $th) {
            $res = '-';
        }

        return $res;
    }
}

if (!function_exists('yearIndo')) {
    function yearIndo($tanggal)
    {
        // conver from 2021-01-01 to 2021
        $pecahkan = explode('-', $tanggal);

        try {
            $res =  $pecahkan[0];
        } catch (\Throwable $th) {
            $res = '-';
        }

        return $res;
    }
}

if (!function_exists('checkPermission')) {
    function checkPermission($permissionId, $roleId)
    {
        $menuRole = RolePermission::where('permission_id', $permissionId)->where('role_id', $roleId)->count();
        return $menuRole > 0 ? true : false;
    }
}
if (!function_exists('authGuardApp')) {
    function authGuardApp()
    {
        return auth()->guard('web');
    }
}

if (!function_exists('toNumber')) {
    function toNumber($value)
    {
        return Str::replace(',', '', $value);
    }
}

if (!function_exists('getNotif')) {
    function getNotif()
    {
        // $user = auth()->user()->id;
        // $notification = NotificationUser::where('user_id', $user)->where('is_read', '0');
        // $listNotif = $notification->get();
        // $data['list_notif'] = $listNotif;
        // return view('include.partial.list_notification', $data);
    }
}


if (!function_exists('getTotalNotif')) {
    function getTotalNotif()
    {
        // $user = auth()->user()->id;
        // $notification = NotificationUser::where('user_id', $user)->where('is_read', '0');
        // $listNotif = $notification->count();
        // return $listNotif;
    }
}
if (!function_exists('getIconMarker')) {
    function getIconMarker($type)
    {
        $icon = SettingIcon::where('marker_type', $type)->first();
        if ($icon) {
            return env('APP_BASE_URL') . '/marker/' . $icon->icon;
        } else {
            return 'https://maps.google.com/mapfiles/ms/icons/red-dot.png';
        }
    }
}
if (!function_exists('getStatusReservasi')) {
    function getStatusReservasi($slug)
    {
        $status = [
            [
                'slug' => 'open',
                'name' => 'Menunggu Persetujuan',
                'color' => 'warning'
            ],
            [
                'slug' => 'moving',
                'name' => 'Rig Move',
                'color' => 'info'
            ],
            [
                'slug' => 'rig-up',
                'name' => 'Rig Up',
                'color' => 'info'
            ],
            [
                'slug' => 'rig-down',
                'name' => 'Rig Down',
                'color' => 'danger'
            ],
            [
                'slug' => 'operation',
                'name' => 'Sedang Beroperasi',
                'color' => 'success'
            ],
            [
                'slug' => 'done',
                'name' => 'Selesai',
                'color' => 'primary'
            ]
        ];

        $res = collect($status)->where('slug', $slug)->first();

        return $res;
    }
}
if (!function_exists('sendNotifWa')) {
    function sendNotifWa($number, $message, $is_image = false)
    {

        // format number if not start with 62
        if (!Str::startsWith($number, '62')) {
            $number = '62' . substr($number, 1);
        }

        $phone = $number . '@s.whatsapp.net';

        if ($is_image) {
            $baseUrl = env('WA_GATEWAY_URL') . '/send/image';
            // check is image is png
            if (pathinfo($is_image, PATHINFO_EXTENSION) == 'png') {
                $is_image = imagecreatefrompng($is_image);
                imagejpeg($is_image, $is_image . '.jpg', 100);
                $is_image = $is_image . '.jpg';
                dd($is_image);
            }


            $curl = curl_init();
            $postfields = array('phone' => $number, 'caption' => $message, 'view_once' => 'false', 'image' => new CURLFILE($is_image), 'compress' => 'false');
            curl_setopt_array($curl, array(
                CURLOPT_URL => $baseUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_HTTPHEADER => [
                    'Content-Type: multipart/form-data'
                ],
                CURLOPT_POSTFIELDS => $postfields

            ));

            $response = curl_exec($curl);

            curl_close($curl);
            return json_decode($response, true);
        } else {
            $baseUrl = env('WA_GATEWAY_URL') . '/send/message';
            $res = Http::withOptions([
                'verify' => false,
            ])->withHeaders([
                'Content-Type' => 'application/json',
            ])->post($baseUrl, [
                'phone' => $phone,
                'message' => $message
            ]);
        }

        return json_decode($res->body(), true);
    }
}
if (!function_exists('hitungAktualTempuh')) {
    function hitungAktualTempuh($jarak)
    {
        $jarak = $jarak;
        $pp = $jarak * 2;
        $total = 24;
        $satukalijalan = 4;
        $totalbagisatukalijalan = $total / $satukalijalan;
        $totalkm = $totalbagisatukalijalan * $pp;
        $r_m = ($totalkm / 20) * 1.2;
        $loadingunloading = 0.55;
        $d12d7 = $loadingunloading * $total;
        $final = $r_m + $d12d7;

        return $final;
    }
}

// limit description if more than 100
if (!function_exists('limitDescription')) {
    function limitDescription($description, $limit = 200)
    {
        $plainText = strip_tags($description);
        return Str::limit($plainText, $limit) . (strlen($plainText) > $limit ? '' : '');
    }
}

if (!function_exists('menuPresiden')) {
    function menuPresiden()
    {
        $menu = PresidenPedia::where('is_active', 1)->orderBy('sort', 'asc')->get();
        return $menu;
    }
}

if (!function_exists('logoBeranda')) {
    function logoBeranda()
    {
        $logo = CmsLogo::find(1);
        return $logo->logo;
    }
}
if (!function_exists('renderFlipbook')) {
    function renderFlipbook($pathFile)
    {
        $getfilenmeWithoutExt = pathinfo($pathFile, PATHINFO_FILENAME);
        $tempDirectory = 'flipbook-render/' . $getfilenmeWithoutExt;


        // check if folder exist and if exist return the images
        if (file_exists($tempDirectory)) {
            $images = [];
            $files = glob($tempDirectory . '/*');
            foreach ($files as $file) {
                $images[] = $file;
            }
            $totalPages = count($images);
            $data['images'] = $images;
            $data['totalPages'] = $totalPages;
            return $data;
        }

        $pdf = new \Spatie\PdfToImage\Pdf(public_path($pathFile));



        // remove folder < 1 hour
        // make directory if not exist
        if (!file_exists($tempDirectory)) {
            mkdir($tempDirectory, 0777, true);
        }
        $totalPages = $pdf->getNumberOfPages();

        for ($i = 1; $i <= $totalPages; $i++) {
            $pdf->setPage($i)
                ->saveImage(public_path($tempDirectory . '/' . $i . '.jpg'));
        }

        $images = [];
        for ($i = 1; $i <= $totalPages; $i++) {
            $images[] = $tempDirectory . '/' . $i . '.jpg';
        }

        $data['images'] = $images;
        $data['totalPages'] = $totalPages;
        return $data;
    }
}
if (!function_exists('footerData')) {
    function footerData()
    {
        $logo = CmsFooter::where('flag', 'logo')->first();

        $judulFooter = CmsFooter::where('flag', 'judul')->first();
        $alamatFooter = CmsFooter::where('flag', 'alamat')->first();
        $emailFooter = CmsFooter::where('flag', 'email')->first();
        $noTelponFooter = CmsFooter::where('flag', 'no_telpon')->first();
        $copyRightFooter = CmsFooter::where('flag', 'copy_right')->first();
        $linkFacebookFooter = CmsFooter::where('flag', 'link_facebook')->first();
        $linkInstagramFooter = CmsFooter::where('flag', 'link_instagram')->first();
        $linkYoutubeFooter = CmsFooter::where('flag', 'link_youtube')->first();
        $linkTwitterFooter = CmsFooter::where('flag', 'link_twitter')->first();

        $data = [
            'logo' => $logo->content,
            'judulFooter' => $judulFooter->content,
            'alamatFooter' => $alamatFooter->content,
            'emailFooter' => $emailFooter->content,
            'noTelponFooter' => $noTelponFooter->content,
            'copyRightFooter' => $copyRightFooter->content,
            'linkFacebookFooter' => $linkFacebookFooter->content,
            'linkInstagramFooter' => $linkInstagramFooter->content,
            'linkYoutubeFooter' => $linkYoutubeFooter->content,
            'linkTwitterFooter' => $linkTwitterFooter->content,
        ];

        return $data;
    }
}

if (!function_exists('countVisitors')) {
    function countVisitors()
    {
        // get client ip
        $ip = request()->header('X-Forwarded-For') ?? request()->ip();
        $check = Visitor::where('ip', $ip)->count();
        if ($check == 0) {
            Visitor::create([
                'ip' => $ip
            ]);
        }
    }
}
if (!function_exists('getMenu')) {
    function getMenu()
    {
        $menuFe = AppMenuFe::where('is_active', 1)->orderBy('sort', 'asc')->whereNull('parent_id')->get();
        return $menuFe;
    }
}
if (!function_exists('visitors')) {
    function visitors()
    {
        return Visitor::count();
    }
}
