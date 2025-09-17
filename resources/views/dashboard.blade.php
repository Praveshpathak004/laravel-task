<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}

                    @if(auth()->user()->active_company_id)
                        @php $activeCompany = auth()->user()->companies()->find(auth()->user()->active_company_id) @endphp
                        @if($activeCompany)
                            <p class="mt-4">Active Company: <strong>{{ $activeCompany->name }}</strong></p>
                        @else
                            <p class="mt-4 text-warning">Active company not found. <a href="{{ route('companies.index') }}">Manage Companies</a></p>
                        @endif
                    @else
                        <p class="mt-4 text-warning">No active company set. <a href="{{ route('companies.index') }}">Manage Companies</a></p>
                    @endif

                    <a href="{{ route('companies.index') }}" class="btn btn-primary mt-4">Manage Companies</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
