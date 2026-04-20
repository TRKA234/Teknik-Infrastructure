@php
    use App\Enums\RepairStatus;
    $includeReported = $includeReported ?? false;
    $selected = $selected ?? '';
@endphp
@foreach(RepairStatus::workflowCases() as $case)
    <option value="{{ $case->value }}" {{ (string) $selected === $case->value ? 'selected' : '' }}>
        {{ $case->label() }}
    </option>
@endforeach
@if($includeReported)
    <option value="{{ RepairStatus::Reported->value }}" {{ (string) $selected === RepairStatus::Reported->value ? 'selected' : '' }}>
        {{ RepairStatus::Reported->label() }} (data lama)
    </option>
@endif
