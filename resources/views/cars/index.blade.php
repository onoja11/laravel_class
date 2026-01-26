@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Cars List</h5>

            {{-- Create Button --}}
            <a href="{{ route('create') }}" class="btn btn-primary btn-sm">
                + Add New Car
            </a>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Model</th>
                        <th>Plate No</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Rate</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($cars as $index => $car)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $car->model }}</td>
                            <td>{{ $car->plate_no }}</td>
                            <td>{{ $car->description }}</td>
                            <td>₦{{ number_format($car->price, 2) }}</td>
                            <td>{{ $car->rate }}/5</td>
                            <td class="text-center">
                                {{-- Edit --}}
                                <a href="{{ route('edit', $car->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('destroy', $car->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this car?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No cars found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
