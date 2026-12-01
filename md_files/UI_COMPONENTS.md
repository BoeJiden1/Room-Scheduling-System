# UI Components Documentation

This document provides comprehensive documentation for all custom UI components in the Room Scheduling System.

> **Live Preview**: Visit `/dev/components` (when `COMPONENT_PREVIEW_ENABLED=true`) to see all components in action.

## Table of Contents

- [Buttons](#buttons)
- [Button Group](#button-group)
- [Inputs](#inputs)
- [Input Group](#input-group)
- [Select](#select)
- [Checkbox & Radio](#checkbox--radio)
- [Toggle/Switch](#toggleswitch)
- [Password Input](#password-input)
- [Date & Time Pickers](#date--time-pickers)
- [Tag Input](#tag-input)
- [Tabs](#tabs)
- [Accordion](#accordion)
- [Rating](#rating)
- [Progress Bar](#progress-bar)
- [Stepper](#stepper)
- [Cards](#cards)
- [Lists](#lists)
- [Tables](#tables)
- [Badges](#badges)
- [Alerts](#alerts)
- [Toasts / Notifications](#toasts--notifications)
- [Notifications (with Actions)](#notifications-with-actions)
- [Modals](#modals)
- [File Upload](#file-upload)
- [Timeline](#timeline)
- [Breadcrumbs](#breadcrumbs)
- [Tooltip](#tooltip)
- [Miscellaneous](#miscellaneous)

---

## Buttons

Basic button component with multiple variants and sizes.

```blade
<x-ui.button>Default Button</x-ui.button>
<x-ui.button variant="primary">Primary</x-ui.button>
<x-ui.button variant="secondary">Secondary</x-ui.button>
<x-ui.button variant="outline">Outline</x-ui.button>
<x-ui.button variant="ghost">Ghost</x-ui.button>
<x-ui.button variant="danger">Danger</x-ui.button>
<x-ui.button variant="success">Success</x-ui.button>
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `variant` | string | `primary` | `primary`, `secondary`, `outline`, `ghost`, `danger`, `success` |
| `size` | string | `md` | `xs`, `sm`, `md`, `lg` |
| `disabled` | bool | `false` | Disable the button |
| `loading` | bool | `false` | Show loading spinner |
| `icon` | bool | `false` | Icon-only button (square) |
| `href` | string | `null` | Render as link |

### With Icons

```blade
<x-ui.button>
    <x-heroicon-o-plus class="w-4 h-4" />
    Add Item
</x-ui.button>

{{-- Icon-only button --}}
<x-ui.button variant="outline" icon>
    <x-heroicon-o-cog-6-tooth class="w-5 h-5" />
</x-ui.button>
```

---

## Button Group

Group related buttons together.

```blade
<x-ui.button-group>
    <x-ui.button variant="outline">Left</x-ui.button>
    <x-ui.button variant="outline">Middle</x-ui.button>
    <x-ui.button variant="outline">Right</x-ui.button>
</x-ui.button-group>

{{-- Vertical --}}
<x-ui.button-group vertical>
    <x-ui.button variant="outline">Top</x-ui.button>
    <x-ui.button variant="outline">Bottom</x-ui.button>
</x-ui.button-group>
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `vertical` | bool | `false` | Stack buttons vertically |

---

## Inputs

Text input component with various states.

```blade
<x-ui.input placeholder="Enter text..." />
<x-ui.input type="email" placeholder="email@example.com" />
<x-ui.input :error="true" value="Invalid" />
<x-ui.input disabled value="Disabled" />
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `type` | string | `text` | Input type |
| `size` | string | `md` | `sm`, `md`, `lg` |
| `error` | bool | `false` | Show error state |
| `disabled` | bool | `false` | Disable input |

### With Livewire

```blade
<x-ui.input wire:model="name" placeholder="Your name" />
<x-ui.input wire:model.live="search" placeholder="Search..." />
```

---

## Input Group

Combine inputs with prefix/suffix addons.

```blade
{{-- Text prefix --}}
<x-ui.input-group>
    <x-ui.input-addon position="left">https://</x-ui.input-addon>
    <x-ui.input class="input input-md input-group-input has-left-addon" placeholder="example.com" />
</x-ui.input-group>

{{-- Icon prefix --}}
<x-ui.input-group>
    <x-ui.input-addon position="left" type="icon">
        <x-heroicon-o-currency-dollar class="w-5 h-5" />
    </x-ui.input-addon>
    <x-ui.input class="input input-md input-group-input has-left-addon" placeholder="0.00" />
</x-ui.input-group>

{{-- Both sides --}}
<x-ui.input-group>
    <x-ui.input-addon position="left">@</x-ui.input-addon>
    <x-ui.input class="input input-md" style="border-radius: 0;" placeholder="username" />
    <x-ui.input-addon position="right">.com</x-ui.input-addon>
</x-ui.input-group>
```

---

## Select

Dropdown select component.

```blade
<x-ui.select wire:model="status">
    <option value="">Choose...</option>
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
</x-ui.select>
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `size` | string | `md` | `sm`, `md`, `lg` |
| `error` | bool | `false` | Show error state |
| `disabled` | bool | `false` | Disable select |

---

## Checkbox & Radio

```blade
{{-- Checkbox --}}
<x-ui.checkbox wire:model="agree" label="I agree to the terms" />
<x-ui.checkbox wire:model="newsletter" label="Subscribe to newsletter" />

{{-- Radio --}}
<x-ui.radio wire:model="plan" value="basic" label="Basic Plan" name="plan" />
<x-ui.radio wire:model="plan" value="pro" label="Pro Plan" name="plan" />
```

---

## Toggle/Switch

Accessible toggle switch with `role="switch"`.

```blade
<x-ui.toggle wire:model="notifications" label="Enable notifications" />
<x-ui.toggle 
    wire:model="marketing" 
    label="Marketing emails" 
    description="Receive promotional content"
/>
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `label` | string | `null` | Toggle label |
| `description` | string | `null` | Helper text below label |
| `size` | string | `md` | `sm`, `md`, `lg` |
| `disabled` | bool | `false` | Disable toggle |
| `labelPosition` | string | `right` | `left`, `right` |

### Accessibility

- `role="switch"` with `aria-checked`
- Keyboard: Space to toggle
- `aria-describedby` for description

---

## Password Input

Password field with show/hide toggle.

```blade
<x-ui.password-input wire:model="password" placeholder="Enter password" />
```

---

## Date & Time Pickers

All pickers use Flatpickr under the hood.

### Date Picker

```blade
<x-ui.datepicker wire:model="date" placeholder="Select date" />
<x-ui.datepicker 
    wire:model="date" 
    :minDate="now()->format('Y-m-d')"
    :maxDate="now()->addMonth()->format('Y-m-d')"
/>
```

### Time Picker

```blade
<x-ui.timepicker wire:model="time" placeholder="Select time" />
<x-ui.timepicker wire:model="time" :time24hr="true" />
<x-ui.timepicker wire:model="time" :minuteIncrement="15" />
```

### DateTime Picker

```blade
<x-form.datetime-picker type="datetime" wire:model="datetime" />
<x-form.datetime-picker type="date" wire:model="date" />
<x-form.datetime-picker type="time" wire:model="time" />
```

---

## Tag Input

Multi-tag input with keyboard support.

```blade
<x-ui.tag-input 
    :tags="['Laravel', 'PHP']" 
    placeholder="Add tags..."
    @tags-updated="handleTags"
/>

{{-- With max tags --}}
<x-ui.tag-input :tags="[]" :maxTags="5" />
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `tags` | array | `[]` | Initial tags |
| `placeholder` | string | `Add a tag...` | Input placeholder |
| `maxTags` | int | `null` | Maximum allowed tags |
| `allowDuplicates` | bool | `false` | Allow duplicate tags |
| `disabled` | bool | `false` | Disable input |

### Keyboard

- **Enter**: Add tag
- **Backspace**: Remove last tag (when input empty)

---

## Tabs

Accessible tabbed interface with keyboard navigation.

```blade
<x-ui.tabs active="tab1">
    <x-slot:tabs>
        <x-ui.tab name="tab1" label="Account" icon="user" />
        <x-ui.tab name="tab2" label="Security" icon="shield-check" />
        <x-ui.tab name="tab3" label="Notifications" icon="bell" />
    </x-slot:tabs>
    
    <x-ui.tab-panel name="tab1">
        Account content here...
    </x-ui.tab-panel>
    <x-ui.tab-panel name="tab2">
        Security content here...
    </x-ui.tab-panel>
    <x-ui.tab-panel name="tab3">
        Notifications content here...
    </x-ui.tab-panel>
</x-ui.tabs>
```

### Variants

```blade
{{-- Pills style --}}
<x-ui.tabs active="tab1" variant="pills">
    <x-slot:tabs>
        <x-ui.tab name="tab1" label="Tab 1" variant="pills" />
        <x-ui.tab name="tab2" label="Tab 2" variant="pills" />
    </x-slot:tabs>
    ...
</x-ui.tabs>

{{-- Underline style --}}
<x-ui.tabs active="tab1" variant="underline">
    <x-slot:tabs>
        <x-ui.tab name="tab1" label="Tab 1" variant="underline" />
        <x-ui.tab name="tab2" label="Tab 2" variant="underline" />
    </x-slot:tabs>
    ...
</x-ui.tabs>
```

### Accessibility

- Arrow keys (←→) to navigate between tabs
- Home/End for first/last tab
- `aria-selected`, `aria-controls`, `role="tablist"`

---

## Accordion

Collapsible content sections.

```blade
<x-ui.accordion>
    <x-ui.accordion-item title="Section 1" icon="question-mark-circle" defaultOpen>
        Content for section 1...
    </x-ui.accordion-item>
    <x-ui.accordion-item title="Section 2">
        Content for section 2...
    </x-ui.accordion-item>
</x-ui.accordion>

{{-- Allow multiple open --}}
<x-ui.accordion multiple>
    ...
</x-ui.accordion>
```

### Props (Accordion)

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `multiple` | bool | `false` | Allow multiple items open |

### Props (Accordion Item)

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `title` | string | required | Item title |
| `icon` | string | `null` | Heroicon name |
| `defaultOpen` | bool | `false` | Open by default |

---

## Rating

Star rating with keyboard navigation.

```blade
{{-- Interactive --}}
<x-ui.rating :value="3" @rating-change="handleRating" />

{{-- Read-only display --}}
<x-ui.rating :value="4.5" readonly showValue />

{{-- Different sizes --}}
<x-ui.rating :value="4" size="sm" readonly />
<x-ui.rating :value="4" size="lg" readonly />

{{-- Primary color --}}
<x-ui.rating :value="4" color="primary" />
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `value` | int | `0` | Current rating |
| `max` | int | `5` | Maximum stars |
| `size` | string | `md` | `sm`, `md`, `lg` |
| `readonly` | bool | `false` | Disable interaction |
| `showValue` | bool | `false` | Show "3/5" text |
| `color` | string | `amber` | `amber`, `primary` |

### Accessibility

- Arrow keys to change rating
- Home/End for min/max
- `role="radiogroup"` with `aria-valuenow`

---

## Progress Bar

```blade
<x-ui.progress :value="75" />
<x-ui.progress :value="50" showLabel label="Upload Progress" />
<x-ui.progress :value="80" variant="success" />
<x-ui.progress :value="60" striped animated size="lg" />
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `value` | int | `0` | Current value |
| `max` | int | `100` | Maximum value |
| `size` | string | `md` | `sm`, `md`, `lg` |
| `variant` | string | `primary` | `primary`, `success`, `warning`, `danger`, `info` |
| `showLabel` | bool | `false` | Show percentage |
| `label` | string | `null` | Custom label text |
| `striped` | bool | `false` | Striped pattern |
| `animated` | bool | `false` | Animate stripes |

---

## Stepper

Multi-step progress indicator.

```blade
<x-ui.stepper 
    :steps="[
        ['title' => 'Account', 'description' => 'Create account'],
        ['title' => 'Profile', 'description' => 'Setup profile'],
        ['title' => 'Complete', 'description' => 'All done'],
    ]" 
    :current="2" 
/>

{{-- Simple variant --}}
<x-ui.stepper 
    :steps="['Step 1', 'Step 2', 'Step 3']" 
    :current="2" 
    variant="simple"
/>
```

---

## Cards

Container component with variants.

```blade
{{-- Basic card --}}
<x-ui.card>
    <x-ui.card-header>
        <h3>Card Title</h3>
    </x-ui.card-header>
    <x-ui.card-body>
        Card content...
    </x-ui.card-body>
    <x-ui.card-footer>
        <x-ui.button>Action</x-ui.button>
    </x-ui.card-footer>
</x-ui.card>

{{-- Variants --}}
<x-ui.card variant="bordered">...</x-ui.card>
<x-ui.card variant="elevated">...</x-ui.card>
<x-ui.card variant="outlined">...</x-ui.card>
<x-ui.card variant="flat">...</x-ui.card>

{{-- Interactive/Clickable --}}
<x-ui.card interactive>Hover me</x-ui.card>
<x-ui.card href="/dashboard">Link card</x-ui.card>
```

### Stats Card

```blade
<x-ui.stats-card 
    title="Total Users" 
    value="1,234" 
    icon="users"
    trend="up"
    trendValue="12%"
/>
```

---

## Lists

Styled list component.

```blade
<x-ui.list variant="bordered" hoverable>
    <x-ui.list-item 
        icon="user" 
        title="John Doe" 
        description="john@example.com"
    >
        <x-slot:trailing>
            <x-ui.badge variant="success">Active</x-ui.badge>
        </x-slot:trailing>
    </x-ui.list-item>
    <x-ui.list-item 
        icon="user" 
        title="Jane Smith" 
        description="jane@example.com"
    />
</x-ui.list>
```

### Props (List)

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `variant` | string | `default` | `default`, `bordered`, `divided` |
| `hoverable` | bool | `false` | Hover effect on items |

### Props (List Item)

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `icon` | string | `null` | Heroicon name |
| `title` | string | `null` | Item title |
| `description` | string | `null` | Secondary text |
| `href` | string | `null` | Make item a link |

---

## Tables

```blade
<x-ui.table striped hover>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>John Doe</td>
            <td>john@example.com</td>
            <td><x-ui.badge variant="success">Active</x-ui.badge></td>
        </tr>
    </tbody>
</x-ui.table>
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `striped` | bool | `false` | Alternating row colors |
| `hover` | bool | `false` | Row hover effect |
| `bordered` | bool | `false` | Cell borders |
| `compact` | bool | `false` | Reduced padding |

### Table Footer (Pagination)

```blade
<x-ui.table-footer 
    :paginator="$users"
    :perPageOptions="[10, 25, 50]"
    :perPage="$perPage"
/>
```

### Helper Components

```blade
{{-- Showing count --}}
<x-ui.showing-count :paginator="$users" />
<x-ui.showing-count :from="1" :to="10" :total="100" />

{{-- Per page select --}}
<x-ui.per-page-select :options="[10, 25, 50]" :selected="25" />

{{-- Pagination --}}
<x-ui.pagination :paginator="$users" :maxPages="5" />
```

---

## Badges

```blade
<x-ui.badge>Default</x-ui.badge>
<x-ui.badge variant="primary">Primary</x-ui.badge>
<x-ui.badge variant="success">Success</x-ui.badge>
<x-ui.badge variant="warning">Warning</x-ui.badge>
<x-ui.badge variant="danger">Danger</x-ui.badge>
<x-ui.badge variant="info">Info</x-ui.badge>

{{-- Sizes --}}
<x-ui.badge size="sm">Small</x-ui.badge>
<x-ui.badge size="lg">Large</x-ui.badge>
```

---

## Alerts

```blade
<x-ui.alert type="info" title="Information">
    This is an informational message.
</x-ui.alert>

<x-ui.alert type="success" title="Success">
    Operation completed successfully.
</x-ui.alert>

<x-ui.alert type="warning" title="Warning">
    Please review before proceeding.
</x-ui.alert>

<x-ui.alert type="danger" title="Error">
    Something went wrong.
</x-ui.alert>
```

---

## Toasts / Notifications

Dynamic toast notifications with auto-dismiss and progress bar.

### Toast Container (Dynamic)

Place once in your layout to enable dynamic toasts:

```blade
{{-- In your layout --}}
<x-ui.toast-container position="top-right" />
```

Trigger toasts from anywhere:

```blade
{{-- Alpine.js --}}
<button @click="$dispatch('toast', { type: 'success', message: 'Saved!' })">
    Save
</button>

{{-- With title --}}
<button @click="$dispatch('toast', { 
    type: 'error', 
    title: 'Error', 
    message: 'Something went wrong' 
})">
    Submit
</button>

{{-- Custom duration --}}
<button @click="$dispatch('toast', { 
    type: 'info', 
    message: 'Quick notification', 
    duration: 2000 
})">
    Quick Toast
</button>
```

```php
// Livewire
$this->dispatch('toast', type: 'success', message: 'Saved!');
```

```javascript
// JavaScript
window.dispatchEvent(new CustomEvent('toast', { 
    detail: { type: 'success', message: 'Saved!' }
}));
```

### Props (Toast Container)

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `position` | string | `top-right` | `top-right`, `top-left`, `top-center`, `bottom-right`, `bottom-left`, `bottom-center` |
| `maxToasts` | int | `5` | Maximum visible toasts |

### Toast Event Options

| Option | Type | Default | Description |
|--------|------|---------|-------------|
| `type` | string | `info` | `success`, `error`, `warning`, `info` |
| `title` | string | `null` | Toast title |
| `message` | string | required | Toast message |
| `duration` | int | `5000` | Auto-dismiss in ms (0 = no auto-dismiss) |

### Inline Toast (Static)

For static inline notifications:

```blade
<x-ui.toast type="success" title="Success!" message="Your changes have been saved." />
<x-ui.toast type="error" title="Error" message="Something went wrong." />
<x-ui.toast type="warning" message="Please review before proceeding." />
<x-ui.toast type="info" title="Tip" message="You can drag and drop files." />

{{-- With auto-dismiss --}}
<x-ui.toast 
    type="success" 
    message="This will disappear in 3 seconds" 
    :duration="3000" 
/>

{{-- Non-dismissible --}}
<x-ui.toast 
    type="info" 
    message="Important notice" 
    :dismissible="false" 
/>
```

### Props (Inline Toast)

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `type` | string | `info` | `success`, `error`, `warning`, `info` |
| `title` | string | `null` | Toast title |
| `message` | string | `null` | Toast message |
| `dismissible` | bool | `true` | Show close button |
| `duration` | int | `null` | Auto-dismiss in ms |
| `icon` | string | `null` | Custom heroicon name |

### Accessibility

- `role="alert"` with `aria-live="assertive"`
- Keyboard dismissible
- Focus management for close button

---

## Notifications (with Actions)

For important messages that require user attention or action. Unlike toasts, notifications are more prominent, persistent, and support action buttons.

```blade
{{-- Basic notification with actions --}}
<x-ui.notification type="info" title="New Update Available">
    Version 2.0 is ready to install with new features.
    <x-slot:actions>
        <x-ui.button size="sm" variant="primary">Update Now</x-ui.button>
        <x-ui.button size="sm" variant="ghost">Remind Later</x-ui.button>
    </x-slot:actions>
</x-ui.notification>

{{-- Success notification --}}
<x-ui.notification type="success" title="Payment Successful">
    Your payment has been processed successfully.
    <x-slot:actions>
        <x-ui.button size="sm" variant="success">View Receipt</x-ui.button>
    </x-slot:actions>
</x-ui.notification>

{{-- Warning notification --}}
<x-ui.notification type="warning" title="Storage Almost Full">
    You've used 90% of your storage space.
    <x-slot:actions>
        <x-ui.button size="sm" class="bg-amber-600 hover:bg-amber-700 text-white">Upgrade</x-ui.button>
        <x-ui.button size="sm" variant="ghost">Manage</x-ui.button>
    </x-slot:actions>
</x-ui.notification>

{{-- Error notification --}}
<x-ui.notification type="error" title="Sync Failed">
    Unable to sync your data. Please try again.
    <x-slot:actions>
        <x-ui.button size="sm" variant="danger">Retry</x-ui.button>
    </x-slot:actions>
</x-ui.notification>

{{-- Simple without actions --}}
<x-ui.notification type="info" title="Tip">
    You can customize your dashboard by dragging widgets.
</x-ui.notification>

{{-- Non-dismissible --}}
<x-ui.notification type="warning" title="Required Action" :dismissible="false">
    Please verify your email to continue.
</x-ui.notification>
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `type` | string | `info` | `success`, `error`, `warning`, `info` |
| `title` | string | `null` | Notification title |
| `dismissible` | bool | `true` | Show close button |
| `icon` | string | `null` | Custom heroicon name |

### Slots

| Slot | Description |
|------|-------------|
| `default` | Notification message content |
| `actions` | Action buttons area |

### When to Use

| Component | Use Case |
|-----------|----------|
| **Toast** | Brief, auto-dismissing feedback (save success, quick errors) |
| **Notification** | Important messages requiring attention or action |
| **Alert** | Inline contextual information within page content |

---

## Modals

```blade
{{-- In Livewire component --}}
<x-ui.button wire:click="$set('showModal', true)">Open Modal</x-ui.button>

<x-ui.modal wire:model="showModal" title="Modal Title" size="md">
    <p>Modal content here...</p>
    
    <x-slot:footer>
        <x-ui.button variant="outline" wire:click="$set('showModal', false)">
            Cancel
        </x-ui.button>
        <x-ui.button wire:click="save">Save</x-ui.button>
    </x-slot:footer>
</x-ui.modal>
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `title` | string | `null` | Modal title |
| `size` | string | `md` | `sm`, `md`, `lg`, `xl`, `full` |
| `closeable` | bool | `true` | Show close button |
| `closeOnEscape` | bool | `true` | Close on Escape key |
| `closeOnClickOutside` | bool | `true` | Close on backdrop click |

### Confirm Modal

```blade
<x-ui.confirm-modal 
    :show="$showConfirm"
    title="Delete Item"
    message="Are you sure you want to delete this item?"
    confirmText="Delete"
    confirmAction="delete"
    closeAction="closeModal"
    variant="danger"
/>
```

---

## File Upload

Drag & drop file upload.

```blade
<x-ui.file-upload wire:model="files" />

{{-- With constraints --}}
<x-ui.file-upload 
    wire:model="avatar"
    accept="image/*"
    :maxSize="5"
    hint="PNG or JPG, max 5MB"
/>

{{-- Multiple files --}}
<x-ui.file-upload wire:model="documents" multiple />

{{-- Compact --}}
<x-ui.file-upload wire:model="file" compact />
```

### Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `accept` | string | `null` | Accepted file types |
| `multiple` | bool | `false` | Allow multiple files |
| `maxSize` | int | `null` | Max size in MB (display only) |
| `hint` | string | `null` | Custom hint text |
| `compact` | bool | `false` | Smaller variant |
| `error` | bool | `false` | Error state |

---

## Timeline

Vertical timeline for events/history.

```blade
<x-ui.timeline>
    <x-ui.timeline-item 
        icon="check-circle" 
        color="success" 
        title="Order Placed" 
        time="2 hours ago"
    >
        Your order has been placed successfully.
    </x-ui.timeline-item>
    
    <x-ui.timeline-item 
        icon="truck" 
        color="info" 
        title="Shipped" 
        time="1 hour ago"
    >
        Package is on its way.
    </x-ui.timeline-item>
    
    <x-ui.timeline-item 
        color="primary" 
        title="Delivery" 
        :last="true"
    >
        Expected today.
    </x-ui.timeline-item>
</x-ui.timeline>
```

### Props (Timeline Item)

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `icon` | string | `null` | Heroicon name |
| `color` | string | `primary` | `primary`, `success`, `warning`, `danger`, `info` |
| `title` | string | `null` | Item title |
| `time` | string | `null` | Timestamp |
| `last` | bool | `false` | Last item (no line below) |

---

## Breadcrumbs

```blade
<x-ui.breadcrumbs :items="[
    ['label' => 'Home', 'href' => '/', 'icon' => 'home'],
    ['label' => 'Products', 'href' => '/products'],
    ['label' => 'Electronics', 'href' => '/products/electronics'],
    ['label' => 'Laptops'],
]" />

{{-- Different separators --}}
<x-ui.breadcrumbs :items="$items" separator="slash" />
<x-ui.breadcrumbs :items="$items" separator="arrow" />
```

---

## Tooltip

```blade
<x-ui.tooltip text="This is a tooltip">
    <x-ui.button>Hover me</x-ui.button>
</x-ui.tooltip>

<x-ui.tooltip text="Top tooltip" position="top">...</x-ui.tooltip>
<x-ui.tooltip text="Bottom tooltip" position="bottom">...</x-ui.tooltip>
```

---

## Miscellaneous

### Spinner

```blade
<x-ui.spinner />
<x-ui.spinner size="sm" />
<x-ui.spinner size="lg" />
```

### Skeleton

```blade
<x-ui.skeleton class="h-4 w-3/4" />
<x-ui.skeleton class="h-4 w-full" />
<x-ui.skeleton class="h-10 w-10 rounded-full" />
```

### Divider

```blade
<x-ui.divider />
```

### Avatar

```blade
<x-ui.avatar name="John Doe" size="sm" />
<x-ui.avatar name="Jane Smith" size="md" />
<x-ui.avatar name="Bob Wilson" size="lg" />
```

### Empty State

```blade
<x-ui.empty-state 
    icon="inbox"
    title="No items found"
    description="Get started by creating your first item."
>
    <x-ui.button>Create Item</x-ui.button>
</x-ui.empty-state>
```

### Go to Top

```blade
{{-- Add at end of page --}}
<x-ui.go-to-top />
```

---

## Theming

All components use CSS custom properties for theming. Colors are defined using `primary-{shade}` classes that map to the active theme.

### Available Themes

Configure in `config/themes.php`:
- Dusty Grape (default)
- Ocean Blue
- Forest Green
- Sunset Orange
- Slate
- Rose Pink
- And more...

### Theme Switcher

```blade
{{-- Enable in .env --}}
THEME_SWITCHER_ENABLED=true

{{-- Use dropdown component --}}
<x-ui.theme-dropdown />
```

---

## Accessibility

All components follow WCAG 2.1 AA guidelines:

- **Keyboard Navigation**: All interactive components are keyboard accessible
- **ARIA Attributes**: Proper roles, states, and properties
- **Focus Indicators**: Visible focus rings on all interactive elements
- **Screen Reader Support**: Meaningful labels and announcements

### Focus Visible

All interactive elements have consistent focus-visible styling:
```css
:focus-visible {
    outline: 2px solid var(--theme-500);
    outline-offset: 2px;
}
```
