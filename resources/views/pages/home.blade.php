@extends('layouts.public')

@php
    $sample = require resource_path('data/sample.php');
    $sports = $sample['sports'];
    $venues = $sample['venues'];
    $cities = $sample['cities'];
    $areaCoords = $sample['areaCoords'];
@endphp

@section('description', 'Temukan dan pesan lapangan futsal, mini soccer, badminton, basket, dan gym terdekat di Kabupaten Banyuwangi melalui SportSpace.')

@section('content')
    <x-home.hero />
    <x-home.search :cities="$cities" :sports="$sports" />
    <x-home.categories :sports="$sports" />
    <x-home.nearby-venues :venues="$venues" :sports="$sports" :cities="$cities" :area-coords="$areaCoords" />
    <x-home.why />
    <x-home.partner-cta />
@endsection
