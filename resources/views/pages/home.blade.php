@extends('layouts.public')

@php
    $sample = require resource_path('data/sample.php');
    $sports = $sample['sports'];
    $venues = array_slice($sample['venues'], 0, 6);
    $cities = $sample['cities'];
@endphp

@section('description', 'Temukan dan pesan lapangan futsal, mini soccer, badminton, basket, dan gym favoritmu dengan lebih mudah melalui SportSpace.')

@section('content')
    <x-home.hero />
    <x-home.search :cities="$cities" :sports="$sports" />
    <x-home.categories :sports="$sports" />
    <x-home.featured-venues :venues="$venues" :sports="$sports" />
    <x-home.why />
    <x-home.partner-cta />
@endsection
