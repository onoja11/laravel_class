@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <h2 class="card-header text-bold text-center">Edit: {{$car->model}}</h2>

                    <div class="card-body">
                        <form method="POST" action="{{ route('update', $car->id) }}">
                            @csrf

                            <div class="row mb-3">
                                <label for="model" class="col-md-4 col-form-label text-md-end">{{ __('Model') }}</label>

                                <div class="col-md-6">
                                    <input id="model" type="text"
                                        class="form-control @error('model') is-invalid @enderror" name="model"
                                        value={{ $car->model }}  autocomplete="name" autofocus>

                                    @error('model')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="plate_no"
                                    class="col-md-4 col-form-label text-md-end">{{ __('plate no') }}</label>

                                <div class="col-md-6">
                                    <input id="plate_no" type="text"
                                        class="form-control @error('plate_no') is-invalid @enderror" name="plate_no"
                                        value={{ $car->plate_no }}  required autocomplete="plate_no">

                                    @error('plate_no')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="description"
                                    class="col-md-4 col-form-label text-md-end">{{ __('Description ') }}</label>

                                <div class="col-md-6">
                                    <input id="description" type="text"
                                        class="form-control @error('description') is-invalid @enderror" name="description"
                                        value={{ $car->description }}  required autocomplete="phone_no">

                                    @error('description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="price"
                                    class="col-md-4 col-form-label text-md-end">{{ __('Price') }}</label>

                                <div class="col-md-6">
                                    <input id="price" type="text"
                                        class="form-control @error('price') is-invalid @enderror" name="price"
                                        value={{ $car->price }}  required autocomplete="price">

                                    @error('price')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            

                            <div class="row mb-3">
                                <label for="rate"
                                    class="col-md-4 col-form-label text-md-end">{{ __('Rate') }}</label>

                                <div class="col-md-6">
                                    <input id="rate" type="number"
                                        class="form-control @error('rate') is-invalid @enderror" name="rate"
                                        required autocomplete="new-rate" value={{ $car->rate }} >

                                    @error('rate')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            

                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Create') }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
