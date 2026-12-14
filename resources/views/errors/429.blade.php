@extends('errors::minimal')

@section('title', 'Demasiadas solicitudes | FresaPOS')
@section('code', '429')
@section('message', __('Too Many Requests'))
