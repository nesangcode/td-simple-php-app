@extends('layout')

@section('content')
    <h1>Top 10 Most Famous Author</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Author Name</th>
                <th>Voter</th>
            </tr>
        </thead>
        <tbody>
            @forelse($authors as $index => $author)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $author->name }}</td>
                    <td>{{ $author->voter_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center;">No authors found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
