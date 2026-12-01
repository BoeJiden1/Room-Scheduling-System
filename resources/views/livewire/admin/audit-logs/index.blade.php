<div class="min-w-0">
    <!-- Page Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900">Audit Logs</h1>
            <p class="text-primary-600">Track system changes and user activity</p>
        </div>
        @if($search || $actionFilter || $tableFilter || $userFilter || $dateFrom || $dateTo)
            <button wire:click="clearFilters" class="btn btn-outline btn-md">
                <x-heroicon-o-x-mark class="w-5 h-5" />
                Clear Filters
            </button>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <x-ui.stats-card title="Total Logs" :value="$stats['total']" color="primary" size="compact">
            <x-slot:icon>
                <x-heroicon-o-document-text class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Today" :value="$stats['today']" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-clock class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="This Week" :value="$stats['this_week']" color="purple" size="compact">
            <x-slot:icon>
                <x-heroicon-o-calendar class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Inserts" :value="$stats['inserts']" color="success" size="compact">
            <x-slot:icon>
                <x-heroicon-o-plus class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Updates" :value="$stats['updates']" color="info" size="compact">
            <x-slot:icon>
                <x-heroicon-o-pencil class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>

        <x-ui.stats-card title="Deletes" :value="$stats['deletes']" color="danger" size="compact">
            <x-slot:icon>
                <x-heroicon-o-trash class="w-5 h-5" />
            </x-slot:icon>
        </x-ui.stats-card>
    </div>

    <!-- Filters -->
    <x-ui.card class="mb-6">
        <x-ui.card-body>
            <div class="flex flex-col gap-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                    <div class="sm:col-span-2">
                        <x-form.search-input 
                            wire:model.live.debounce.300ms="search"
                            placeholder="Search logs..."
                            class="w-full"
                        />
                    </div>
                    <select wire:model.live="actionFilter" class="input input-md select w-full">
                        <option value="">All Actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}">{{ $action }}</option>
                        @endforeach
                    </select>
                    <select wire:model.live="tableFilter" class="input input-md select w-full">
                        <option value="">All Tables</option>
                        @foreach($tables as $table)
                            <option value="{{ $table }}">{{ $table }}</option>
                        @endforeach
                    </select>
                    <x-ui.searchable-select
                        wire:model.live="userFilter"
                        :options="$userFilterOptions"
                        placeholder="All Users"
                        searchPlaceholder="Search users..."
                    />
                    <x-ui.date-range-picker 
                        from-model="dateFrom"
                        to-model="dateTo"
                        placeholder="Date range"
                    />

                    {{-- Desktop: Icon only --}}
                    <div class="hidden sm:flex items-center">
                        <x-ui.clear-filters-button 
                            wire:click="clearFilters" 
                            :show="$this->hasActiveFilters" 
                        />
                    </div>
                </div>

                {{-- Mobile: Full button --}}
                <div class="flex sm:hidden">
                    <x-ui.clear-filters-button-mobile 
                        wire:click="clearFilters" 
                        :show="$this->hasActiveFilters" 
                    />
                </div>
            </div>
        </x-ui.card-body>
    </x-ui.card>

    <!-- Audit Logs Table -->
    <x-ui.card class="overflow-hidden">
        @if($logs->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <x-heroicon-o-document-text class="w-8 h-8 text-primary-400" />
                </div>
                <h3 class="text-lg font-semibold text-primary-900 mb-1">No audit logs found</h3>
                <p class="text-primary-500">Try adjusting your filters</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table min-w-[900px]">
                    <thead>
                        <tr>
                            <x-ui.table-header class="w-[60px]">No.</x-ui.table-header>
                            <x-ui.table-header sortable field="created_at" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault" wire:click="sort('created_at')">
                                Timestamp
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="user" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault" wire:click="sort('user')">
                                User
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="action" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault" wire:click="sort('action')">
                                Action
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="table" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault" wire:click="sort('table')">
                                Table
                            </x-ui.table-header>
                            <x-ui.table-header sortable field="record_id" :sortField="$sortField" :sortDirection="$sortDirection" :isDefault="$this->isSortDefault" wire:click="sort('record_id')">
                                Record ID
                            </x-ui.table-header>
                            <x-ui.table-header>Details</x-ui.table-header>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr class="hover:bg-primary-50">
                                <td class="text-center text-primary-500 text-sm">{{ $logs->firstItem() + $loop->index }}</td>
                                <td>
                                    <div>
                                        <p class="text-sm text-primary-900">{{ $log->created_at->format('M j, Y') }}</p>
                                        <p class="text-xs text-primary-500">{{ $log->created_at->format('g:i:s A') }}</p>
                                    </div>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <x-ui.avatar 
                                            :src="$log->user?->avatar_url" 
                                            :initials="$log->user?->initials ?? 'SY'" 
                                            size="sm"
                                            :alt="$log->user?->full_name ?? 'System'"
                                        />
                                        <span class="text-primary-900">{{ $log->user?->full_name ?? 'System' }}</span>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $actionVariant = match($log->action) {
                                            'INSERT' => 'success',
                                            'UPDATE' => 'primary',
                                            'DELETE' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <x-ui.badge variant="{{ $actionVariant }}">{{ $log->action }}</x-ui.badge>
                                </td>
                                <td>
                                    <span class="text-primary-600 font-mono text-sm">{{ $log->table_name }}</span>
                                </td>
                                <td>
                                    <span class="text-primary-900 font-mono text-sm">{{ $log->record_id ?? '—' }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center">
                                        <x-ui.tooltip text="View details">
                                            <button 
                                                wire:click="viewDetails({{ $log->id }})"
                                                class="btn btn-ghost btn-sm btn-icon"
                                            >
                                                <x-heroicon-o-eye class="w-4 h-4" />
                                            </button>
                                        </x-ui.tooltip>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-ui.table-footer :paginator="$logs" :perPage="$perPage" />
        @endif
    </x-ui.card>

    <!-- Detail Modal -->
    <x-ui.form-modal :show="$showDetailModal && $selectedLog" title="Audit Log Details" size="xl" closeAction="closeModal">
        <x-slot:body>
            @if($selectedLog)
            <!-- Summary Info -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6 p-4 bg-primary-50 rounded-lg">
                <div>
                    <p class="text-xs text-primary-500 mb-1">Timestamp</p>
                    <p class="text-sm font-medium text-primary-900">{{ $selectedLog['created_at'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-primary-500 mb-1">User</p>
                    <p class="text-sm font-medium text-primary-900">{{ $selectedLog['user'] }}</p>
                </div>
                <div>
                    <p class="text-xs text-primary-500 mb-1">Action</p>
                    @php
                        $actionVariant = match($selectedLog['action']) {
                            'INSERT' => 'success',
                            'UPDATE' => 'primary',
                            'DELETE' => 'danger',
                            default => 'secondary',
                        };
                        $actionLabel = match($selectedLog['action']) {
                            'INSERT' => 'Created',
                            'UPDATE' => 'Updated',
                            'DELETE' => 'Deleted',
                            default => $selectedLog['action'],
                        };
                    @endphp
                    <x-ui.badge variant="{{ $actionVariant }}">{{ $actionLabel }}</x-ui.badge>
                </div>
                <div>
                    <p class="text-xs text-primary-500 mb-1">Record</p>
                    <p class="text-sm font-medium text-primary-900">{{ ucfirst(str_replace('_', ' ', rtrim($selectedLog['table_name'], 's'))) }} #{{ $selectedLog['record_id'] ?? '—' }}</p>
                </div>
            </div>

            @php
                // Helper function to format field names
                $formatFieldName = function($key) {
                    return ucfirst(str_replace('_', ' ', $key));
                };
                
                // Helper function to format values
                $formatValue = function($value, $key) {
                    if (is_null($value)) return '—';
                    if (is_bool($value)) return $value ? 'Yes' : 'No';
                    if (is_array($value)) return implode(', ', $value);
                    
                    // Format dates
                    if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $value)) {
                        try {
                            return \Carbon\Carbon::parse($value)->format('M j, Y g:i A');
                        } catch (\Exception $e) {
                            return $value;
                        }
                    }
                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                        try {
                            return \Carbon\Carbon::parse($value)->format('M j, Y');
                        } catch (\Exception $e) {
                            return $value;
                        }
                    }
                    
                    // Truncate long strings
                    if (is_string($value) && strlen($value) > 100) {
                        return substr($value, 0, 100) . '...';
                    }
                    
                    return $value;
                };
                
                // Fields to skip in display
                $skipFields = ['id', 'created_at', 'updated_at', 'deleted_at', 'remember_token', 'password'];
            @endphp

            @if($selectedLog['action'] === 'UPDATE' && $selectedLog['old_value'] && $selectedLog['new_value'])
                <div class="mb-4">
                    <h4 class="text-sm font-semibold text-primary-900 mb-3 flex items-center gap-2">
                        <x-heroicon-o-arrow-path class="w-4 h-4 text-blue-500" />
                        Changes Made
                    </h4>
                    <div class="border border-primary-200 rounded-lg overflow-hidden">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-primary-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-primary-600">Field</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-primary-600">Previous Value</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-primary-600">New Value</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-primary-100">
                                @foreach($selectedLog['new_value'] as $key => $newVal)
                                    @if(!in_array($key, $skipFields))
                                        @php
                                            $oldVal = $selectedLog['old_value'][$key] ?? null;
                                            $hasChanged = $oldVal !== $newVal;
                                        @endphp
                                        <tr class="{{ $hasChanged ? 'bg-yellow-50' : '' }}">
                                            <td class="px-4 py-2 font-medium text-primary-700 text-left">{{ $formatFieldName($key) }}</td>
                                            <td class="px-4 py-2 text-left {{ $hasChanged ? 'text-red-600 line-through' : 'text-primary-600' }}">
                                                {{ $formatValue($oldVal, $key) }}
                                            </td>
                                            <td class="px-4 py-2 text-left {{ $hasChanged ? 'text-green-600 font-medium' : 'text-primary-600' }}">
                                                {{ $formatValue($newVal, $key) }}
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @elseif($selectedLog['action'] === 'INSERT' && $selectedLog['new_value'])
                <div class="mb-4">
                    <h4 class="text-sm font-semibold text-primary-900 mb-3 flex items-center gap-2">
                        <x-heroicon-o-plus class="w-4 h-4 text-green-500" />
                        Created Record
                    </h4>
                    <div class="border border-green-200 rounded-lg overflow-hidden bg-green-50/50">
                        <table class="w-full text-sm text-left">
                            <tbody class="divide-y divide-green-100">
                                @foreach($selectedLog['new_value'] as $key => $value)
                                    @if(!in_array($key, $skipFields))
                                        <tr>
                                            <td class="px-4 py-2 font-medium text-primary-700 w-1/3 text-left">{{ $formatFieldName($key) }}</td>
                                            <td class="px-4 py-2 text-primary-900 text-left">{{ $formatValue($value, $key) }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @elseif($selectedLog['action'] === 'DELETE' && $selectedLog['old_value'])
                <div class="mb-4">
                    <h4 class="text-sm font-semibold text-primary-900 mb-3 flex items-center gap-2">
                        <x-heroicon-o-trash class="w-4 h-4 text-red-500" />
                        Deleted Record
                    </h4>
                    <div class="border border-red-200 rounded-lg overflow-hidden bg-red-50/50">
                        <table class="w-full text-sm text-left">
                            <tbody class="divide-y divide-red-100">
                                @foreach($selectedLog['old_value'] as $key => $value)
                                    @if(!in_array($key, $skipFields))
                                        <tr>
                                            <td class="px-4 py-2 font-medium text-primary-700 w-1/3 text-left">{{ $formatFieldName($key) }}</td>
                                            <td class="px-4 py-2 text-red-700 line-through text-left">{{ $formatValue($value, $key) }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="text-center py-8 text-primary-500">
                    <x-heroicon-o-document-text class="w-12 h-12 mx-auto mb-2 text-primary-300" />
                    No additional data available for this log entry
                </div>
            @endif
            @endif
        </x-slot:body>

        <x-slot:footer>
            <button type="button" wire:click="closeModal" class="btn btn-primary btn-md">Close</button>
        </x-slot:footer>
    </x-ui.form-modal>
</div>
