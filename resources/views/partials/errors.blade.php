@if ($errors->any())
    <x-alert type="danger" role="alert" class="mb-6">
        <div>
            <strong class="font-semibold">Please fix the following errors:</strong>

            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </x-alert>
@endif
