@if ($errors->any())
    <ul class="space-y-1 rounded-lg bg-red-50 p-3 text-sm text-red-700">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif