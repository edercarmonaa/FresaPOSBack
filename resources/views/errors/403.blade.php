@extends('errors::minimal')

@section('title', 'Acceso denegado | FresaPOS')
@section('code', '403')
@section('message', __($exception->getMessage() ?: 'Forbidden'))
