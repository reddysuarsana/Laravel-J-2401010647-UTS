<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class TemanController extends Controller
{
    private $dt = [
        [
            "idbuku"=>1,
            "namatamu"=>"Andika Pratama",
            "alamat"=>"jalan buda",
            "kota"=>"bengkulu",
            "wa"=>"085337495901",
        ],
        [
            "idbuku" => 2,
            "namatamu" => "Dewi Lestari",
            "alamat" => "Jalan Mawar No. 12",
            "kota" => "Denpasar",
            "wa" => "085238649872",
        ],
        [
            "idbuku" => 3,
            "namatamu" => "Made Santosa",
            "alamat" => "Jalan Kebo Iwa",
            "kota" => "Badung",
            "wa" => "081234567890",
        ],
        [
            "idbuku" => 4,
            "namatamu" => "Rizky Ramadhan",
            "alamat" => "Jalan Merdeka Barat",
            "kota" => "Jakarta",
            "wa" => "082145678934",
        ],
        [
            "idbuku" => 5,
            "namatamu" => "Putu Ayu Saraswati",
            "alamat" => "Jalan Gunung Agung",
            "kota" => "Tabanan",
            "wa" => "081356789032",
        ],
        [
            "idbuku" => 6,
            "namatamu" => "Bagus Pramana",
            "alamat" => "Jalan Surapati",
            "kota" => "Singaraja",
            "wa" => "085239847651",
        ],
        [
            "idbuku" => 7,
            "namatamu" => "Citra Anggraini",
            "alamat" => "Jalan Diponegoro",
            "kota" => "Yogyakarta",
            "wa" => "087654321098",
        ],
        [
            "idbuku" => 8,
            "namatamu" => "Wayan Sudarsana",
            "alamat" => "Jalan Raya Ubud",
            "kota" => "Gianyar",
            "wa" => "081238945672",
        ],
        [
            "idbuku" => 9,
            "namatamu" => "Lestari Widya",
            "alamat" => "Jalan Veteran",
            "kota" => "Surabaya",
            "wa" => "082134567897",
        ],
        [
            "idbuku" => 10,
            "namatamu" => "Komang Aditya",
            "alamat" => "Jalan Nusa Indah",
            "kota" => "Bangli",
            "wa" => "085237845612",
        ]
        ];
    public function index(){
        $data = $this->dt; 
            return view("teman",compact('data'));
    }
    public function detail( $id ){
        $data = collect($this->dt)->firstWhere('idbuku', $id);
        if(!$data){
            abort(404, "Data Tidak Ada");
        }
        return view('detailview', compact('data'));
    }
}