<div class="min-h-screen bg-primary-50">
    <!-- Header -->
    <header class="bg-white border-b border-primary-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                        <x-heroicon-o-swatch class="w-6 h-6 text-white" />
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-primary-900">UI Components</h1>
                        <p class="text-xs text-primary-500">Preview & Test</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <x-ui.theme-dropdown />
                    <x-ui.button variant="outline" size="sm" href="/">
                        <x-heroicon-o-arrow-left class="w-4 h-4" />
                        Back
                    </x-ui.button>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Navigation -->
        <nav class="mb-8 flex flex-wrap gap-2">
            @foreach(['buttons', 'button-groups', 'inputs', 'input-groups', 'selects', 'date-time', 'toggles', 'tabs', 'accordion', 'rating', 'progress', 'stepper', 'cards', 'lists', 'tables', 'badges', 'alerts', 'toasts', 'notifications', 'modals', 'file-upload', 'tag-input', 'timeline', 'breadcrumbs', 'misc'] as $section)
                <a href="#{{ $section }}" class="px-3 py-1.5 text-sm font-medium rounded-lg bg-white border border-primary-200 text-primary-700 hover:bg-primary-50 transition-colors">
                    {{ ucfirst(str_replace('-', ' ', $section)) }}
                </a>
            @endforeach
        </nav>

        <div class="space-y-12">

            <!-- Buttons Section -->
            <section id="buttons" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-cursor-arrow-rays class="w-5 h-5" />
                    Buttons
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="space-y-6">
                            <!-- Variants -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Variants</h3>
                                <div class="flex flex-wrap gap-3">
                                    <x-ui.button variant="primary">Primary</x-ui.button>
                                    <x-ui.button variant="secondary">Secondary</x-ui.button>
                                    <x-ui.button variant="outline">Outline</x-ui.button>
                                    <x-ui.button variant="ghost">Ghost</x-ui.button>
                                    <x-ui.button variant="danger">Danger</x-ui.button>
                                    <x-ui.button variant="success">Success</x-ui.button>
                                </div>
                            </div>
                            <!-- Sizes -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Sizes</h3>
                                <div class="flex flex-wrap items-center gap-3">
                                    <x-ui.button size="xs">Extra Small</x-ui.button>
                                    <x-ui.button size="sm">Small</x-ui.button>
                                    <x-ui.button size="md">Medium</x-ui.button>
                                    <x-ui.button size="lg">Large</x-ui.button>
                                </div>
                            </div>
                            <!-- With Icons -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">With Icons</h3>
                                <div class="flex flex-wrap gap-3">
                                    <x-ui.button>
                                        <x-heroicon-o-plus class="w-4 h-4" />
                                        Add Item
                                    </x-ui.button>
                                    <x-ui.button variant="danger">
                                        <x-heroicon-o-trash class="w-4 h-4" />
                                        Delete
                                    </x-ui.button>
                                    <x-ui.button variant="outline" icon>
                                        <x-heroicon-o-cog-6-tooth class="w-5 h-5" />
                                    </x-ui.button>
                                </div>
                            </div>
                            <!-- States -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">States</h3>
                                <div class="flex flex-wrap gap-3">
                                    <x-ui.button disabled>Disabled</x-ui.button>
                                    <x-ui.button loading>Loading</x-ui.button>
                                </div>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Button Groups Section -->
            <section id="button-groups" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-squares-2x2 class="w-5 h-5" />
                    Button Groups
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="space-y-6">
                            <!-- Horizontal -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Horizontal</h3>
                                <div class="flex flex-wrap gap-4">
                                    <x-ui.button-group>
                                        <x-ui.button variant="outline">Left</x-ui.button>
                                        <x-ui.button variant="outline">Middle</x-ui.button>
                                        <x-ui.button variant="outline">Right</x-ui.button>
                                    </x-ui.button-group>
                                    
                                    <x-ui.button-group>
                                        <x-ui.button variant="primary">
                                            <x-heroicon-o-chevron-left class="w-4 h-4" />
                                        </x-ui.button>
                                        <x-ui.button variant="primary">
                                            <x-heroicon-o-chevron-right class="w-4 h-4" />
                                        </x-ui.button>
                                    </x-ui.button-group>
                                </div>
                            </div>
                            <!-- With Icons -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">With Icons (Toolbar)</h3>
                                <x-ui.button-group>
                                    <x-ui.button variant="outline" size="sm">
                                        <x-heroicon-o-bold class="w-4 h-4" />
                                    </x-ui.button>
                                    <x-ui.button variant="outline" size="sm">
                                        <x-heroicon-o-italic class="w-4 h-4" />
                                    </x-ui.button>
                                    <x-ui.button variant="outline" size="sm">
                                        <x-heroicon-s-underline class="w-4 h-4" />
                                    </x-ui.button>
                                    <x-ui.button variant="outline" size="sm">
                                        <x-heroicon-o-strikethrough class="w-4 h-4" />
                                    </x-ui.button>
                                </x-ui.button-group>
                            </div>
                            <!-- Vertical -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Vertical</h3>
                                <x-ui.button-group vertical>
                                    <x-ui.button variant="outline">Top</x-ui.button>
                                    <x-ui.button variant="outline">Middle</x-ui.button>
                                    <x-ui.button variant="outline">Bottom</x-ui.button>
                                </x-ui.button-group>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Inputs Section -->
            <section id="inputs" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-pencil-square class="w-5 h-5" />
                    Inputs
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-ui.label for="text-demo">Text Input</x-ui.label>
                                <x-ui.input id="text-demo" wire:model="textInput" placeholder="Enter text..." />
                            </div>
                            <div>
                                <x-ui.label for="email-demo">Email Input</x-ui.label>
                                <x-ui.input type="email" id="email-demo" placeholder="email@example.com" />
                            </div>
                            <div>
                                <x-ui.label for="password-demo">Password Input</x-ui.label>
                                <x-ui.password-input id="password-demo" wire:model="passwordValue" placeholder="Enter password..." />
                            </div>
                            <div>
                                <x-ui.label for="error-demo">With Error</x-ui.label>
                                <x-ui.input id="error-demo" :error="true" value="Invalid value" />
                                <p class="error-text">This field has an error.</p>
                            </div>
                            <div>
                                <x-ui.label for="disabled-demo">Disabled</x-ui.label>
                                <x-ui.input id="disabled-demo" disabled value="Cannot edit" />
                            </div>
                            <div class="md:col-span-2">
                                <x-ui.label for="textarea-demo">Textarea</x-ui.label>
                                <x-ui.textarea id="textarea-demo" wire:model="textareaValue" placeholder="Enter longer text..." rows="3" />
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Input Groups Section -->
            <section id="input-groups" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-rectangle-group class="w-5 h-5" />
                    Input Groups
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- With Text Addon -->
                            <div>
                                <x-ui.label>With Text Prefix</x-ui.label>
                                <x-ui.input-group class="mt-1">
                                    <x-ui.input-addon position="left">https://</x-ui.input-addon>
                                    <x-ui.input class="input input-md input-group-input has-left-addon" placeholder="example.com" />
                                </x-ui.input-group>
                            </div>
                            <div>
                                <x-ui.label>With Text Suffix</x-ui.label>
                                <x-ui.input-group class="mt-1">
                                    <x-ui.input class="input input-md input-group-input has-right-addon" placeholder="username" />
                                    <x-ui.input-addon position="right">@gmail.com</x-ui.input-addon>
                                </x-ui.input-group>
                            </div>
                            <!-- With Icon Addon -->
                            <div>
                                <x-ui.label>With Icon Prefix</x-ui.label>
                                <x-ui.input-group class="mt-1">
                                    <x-ui.input-addon position="left" type="icon">
                                        <x-heroicon-o-currency-dollar class="w-5 h-5" />
                                    </x-ui.input-addon>
                                    <x-ui.input type="number" class="input input-md input-group-input has-left-addon" placeholder="0.00" />
                                </x-ui.input-group>
                            </div>
                            <div>
                                <x-ui.label>With Icon Suffix</x-ui.label>
                                <x-ui.input-group class="mt-1">
                                    <x-ui.input class="input input-md input-group-input has-right-addon" placeholder="Search..." />
                                    <x-ui.input-addon position="right" type="icon">
                                        <x-heroicon-o-magnifying-glass class="w-5 h-5" />
                                    </x-ui.input-addon>
                                </x-ui.input-group>
                            </div>
                            <!-- Both Sides -->
                            <div class="md:col-span-2">
                                <x-ui.label>With Both Prefix & Suffix</x-ui.label>
                                <x-ui.input-group class="mt-1">
                                    <x-ui.input-addon position="left" type="icon">
                                        <x-heroicon-o-globe-alt class="w-5 h-5" />
                                    </x-ui.input-addon>
                                    <x-ui.input class="input input-md input-group-input has-left-addon has-right-addon" placeholder="Enter website URL" style="border-radius: 0;" />
                                    <x-ui.input-addon position="right">.com</x-ui.input-addon>
                                </x-ui.input-group>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Selects Section -->
            <section id="selects" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-chevron-up-down class="w-5 h-5" />
                    Selects & Pickers
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-ui.label for="select-demo">Basic Select</x-ui.label>
                                <x-ui.select id="select-demo" wire:model="selectValue">
                                    <option value="">Choose an option...</option>
                                    <option value="1">Option 1</option>
                                    <option value="2">Option 2</option>
                                    <option value="3">Option 3</option>
                                </x-ui.select>
                            </div>
                            <div>
                                <x-ui.label for="date-demo">Date Picker</x-ui.label>
                                <x-ui.datepicker id="date-demo" wire:model="dateValue" placeholder="Select date..." />
                            </div>
                            <div>
                                <x-ui.label>Checkbox</x-ui.label>
                                <div class="mt-2">
                                    <x-ui.checkbox wire:model="checkboxValue" label="I agree to the terms" />
                                </div>
                            </div>
                            <div>
                                <x-ui.label>Radio Buttons</x-ui.label>
                                <div class="mt-2 space-y-2">
                                    <x-ui.radio wire:model="radioValue" value="option1" label="Option 1" name="radio-demo" />
                                    <x-ui.radio wire:model="radioValue" value="option2" label="Option 2" name="radio-demo" />
                                </div>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>


            <!-- Date & Time Pickers Section -->
            <section id="date-time" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-calendar-days class="w-5 h-5" />
                    Date & Time Pickers
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <!-- Date Picker -->
                            <div>
                                <x-ui.label for="datepicker-demo">Date Picker</x-ui.label>
                                <x-ui.datepicker 
                                    id="datepicker-demo" 
                                    wire:model="dateValue" 
                                    placeholder="Select date..."
                                />
                                <p class="helper-text">Uses Flatpickr for date selection</p>
                            </div>
                            
                            <!-- Time Picker -->
                            <div>
                                <x-ui.label for="timepicker-demo">Time Picker</x-ui.label>
                                <x-ui.timepicker 
                                    id="timepicker-demo" 
                                    wire:model="timeValue" 
                                    placeholder="Select time..."
                                />
                                <p class="helper-text">12-hour format with AM/PM</p>
                            </div>
                            
                            <!-- Time Picker 24hr -->
                            <div>
                                <x-ui.label for="timepicker-24h">Time Picker (24hr)</x-ui.label>
                                <x-ui.timepicker 
                                    id="timepicker-24h" 
                                    wire:model="timeValue" 
                                    :time24hr="true"
                                    placeholder="Select time..."
                                />
                                <p class="helper-text">24-hour format</p>
                            </div>
                            
                            <!-- DateTime Picker -->
                            <div>
                                <x-ui.label for="datetime-demo">DateTime Picker</x-ui.label>
                                <x-form.datetime-picker 
                                    id="datetime-demo" 
                                    type="datetime"
                                    wire:model="datetimeValue" 
                                />
                                <p class="helper-text">Combined date and time</p>
                            </div>
                            
                            <!-- Date with Min/Max -->
                            <div>
                                <x-ui.label for="date-minmax">Date with Constraints</x-ui.label>
                                <x-ui.datepicker 
                                    id="date-minmax" 
                                    wire:model="dateValue" 
                                    :minDate="now()->format('Y-m-d')"
                                    :maxDate="now()->addMonth()->format('Y-m-d')"
                                    placeholder="Future dates only..."
                                />
                                <p class="helper-text">Min: today, Max: +1 month</p>
                            </div>
                            
                            <!-- Time with Increment -->
                            <div>
                                <x-ui.label for="time-increment">Time (15min intervals)</x-ui.label>
                                <x-ui.timepicker 
                                    id="time-increment" 
                                    wire:model="timeValue" 
                                    :minuteIncrement="15"
                                    placeholder="Select time..."
                                />
                                <p class="helper-text">15-minute increments</p>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Toggles Section -->
            <section id="toggles" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-adjustments-horizontal class="w-5 h-5" />
                    Toggle / Switch
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="space-y-6">
                            <!-- Sizes -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Sizes</h3>
                                <div class="flex flex-wrap items-center gap-6">
                                    <x-ui.toggle size="sm" label="Small" />
                                    <x-ui.toggle size="md" label="Medium" />
                                    <x-ui.toggle size="lg" label="Large" />
                                </div>
                            </div>
                            <!-- With Description -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">With Description</h3>
                                <div class="space-y-4">
                                    <x-ui.toggle label="Email notifications" description="Receive email updates about your account" />
                                    <x-ui.toggle label="Marketing emails" description="Receive emails about new features and offers" />
                                </div>
                            </div>
                            <!-- Label Position -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Label Position</h3>
                                <div class="flex flex-wrap items-center gap-6">
                                    <x-ui.toggle label="Label Right" labelPosition="right" />
                                    <x-ui.toggle label="Label Left" labelPosition="left" />
                                </div>
                            </div>
                            <!-- States -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">States</h3>
                                <div class="flex flex-wrap items-center gap-6">
                                    <x-ui.toggle label="Disabled Off" disabled />
                                    <x-ui.toggle label="Disabled On" disabled checked />
                                </div>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Tabs Section -->
            <section id="tabs" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-rectangle-group class="w-5 h-5" />
                    Tabs
                </h2>
                <div class="space-y-8">
                    <!-- Default Tabs -->
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Default Style</h3>
                        </x-ui.card-header>
                        <x-ui.card-body>
                            <x-ui.tabs active="tab1">
                                <x-slot:tabs>
                                    <x-ui.tab name="tab1" label="Account" icon="user" />
                                    <x-ui.tab name="tab2" label="Security" icon="shield-check" />
                                    <x-ui.tab name="tab3" label="Notifications" icon="bell" />
                                </x-slot:tabs>
                                
                                <x-ui.tab-panel name="tab1">
                                    <p class="text-primary-600">Account settings content goes here.</p>
                                </x-ui.tab-panel>
                                <x-ui.tab-panel name="tab2">
                                    <p class="text-primary-600">Security settings content goes here.</p>
                                </x-ui.tab-panel>
                                <x-ui.tab-panel name="tab3">
                                    <p class="text-primary-600">Notification preferences content goes here.</p>
                                </x-ui.tab-panel>
                            </x-ui.tabs>
                        </x-ui.card-body>
                    </x-ui.card>

                    <!-- Pills Tabs -->
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Pills Style</h3>
                        </x-ui.card-header>
                        <x-ui.card-body>
                            <x-ui.tabs active="pills1" variant="pills">
                                <x-slot:tabs>
                                    <x-ui.tab name="pills1" label="Overview" variant="pills" />
                                    <x-ui.tab name="pills2" label="Analytics" variant="pills" />
                                    <x-ui.tab name="pills3" label="Reports" variant="pills" />
                                </x-slot:tabs>
                                
                                <x-ui.tab-panel name="pills1">
                                    <p class="text-primary-600">Overview content with pills style tabs.</p>
                                </x-ui.tab-panel>
                                <x-ui.tab-panel name="pills2">
                                    <p class="text-primary-600">Analytics content with pills style tabs.</p>
                                </x-ui.tab-panel>
                                <x-ui.tab-panel name="pills3">
                                    <p class="text-primary-600">Reports content with pills style tabs.</p>
                                </x-ui.tab-panel>
                            </x-ui.tabs>
                        </x-ui.card-body>
                    </x-ui.card>

                    <!-- Underline Tabs -->
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Underline Style</h3>
                        </x-ui.card-header>
                        <x-ui.card-body>
                            <x-ui.tabs active="under1" variant="underline">
                                <x-slot:tabs>
                                    <x-ui.tab name="under1" label="Details" variant="underline" />
                                    <x-ui.tab name="under2" label="Reviews" variant="underline" />
                                    <x-ui.tab name="under3" label="FAQ" variant="underline" />
                                </x-slot:tabs>
                                
                                <x-ui.tab-panel name="under1">
                                    <p class="text-primary-600">Details content with underline style tabs.</p>
                                </x-ui.tab-panel>
                                <x-ui.tab-panel name="under2">
                                    <p class="text-primary-600">Reviews content with underline style tabs.</p>
                                </x-ui.tab-panel>
                                <x-ui.tab-panel name="under3">
                                    <p class="text-primary-600">FAQ content with underline style tabs.</p>
                                </x-ui.tab-panel>
                            </x-ui.tabs>
                        </x-ui.card-body>
                    </x-ui.card>
                </div>
            </section>

            <!-- Accordion Section -->
            <section id="accordion" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-bars-3-bottom-left class="w-5 h-5" />
                    Accordion
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Single Open -->
                    <div>
                        <h3 class="text-sm font-medium text-primary-700 mb-3">Single Open (Default)</h3>
                        <x-ui.accordion>
                            <x-ui.accordion-item title="What is your refund policy?" icon="question-mark-circle" defaultOpen>
                                We offer a 30-day money-back guarantee on all purchases. If you're not satisfied, contact our support team for a full refund.
                            </x-ui.accordion-item>
                            <x-ui.accordion-item title="How do I contact support?" icon="chat-bubble-left-right">
                                You can reach our support team via email at support@example.com or through our live chat feature available 24/7.
                            </x-ui.accordion-item>
                            <x-ui.accordion-item title="Can I upgrade my plan?" icon="arrow-trending-up">
                                Yes! You can upgrade your plan at any time from your account settings. The price difference will be prorated.
                            </x-ui.accordion-item>
                        </x-ui.accordion>
                    </div>

                    <!-- Multiple Open -->
                    <div>
                        <h3 class="text-sm font-medium text-primary-700 mb-3">Multiple Open</h3>
                        <x-ui.accordion multiple>
                            <x-ui.accordion-item title="Getting Started" defaultOpen>
                                Welcome to our platform! Here's how to get started with your new account.
                            </x-ui.accordion-item>
                            <x-ui.accordion-item title="Account Settings">
                                Manage your profile, security settings, and notification preferences.
                            </x-ui.accordion-item>
                            <x-ui.accordion-item title="Billing Information">
                                View your invoices, update payment methods, and manage subscriptions.
                            </x-ui.accordion-item>
                        </x-ui.accordion>
                    </div>
                </div>
            </section>

            <!-- Rating Section -->
            <section id="rating" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-star class="w-5 h-5" />
                    Rating
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="space-y-6">
                            <!-- Interactive -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Interactive</h3>
                                <div class="flex flex-wrap items-center gap-6">
                                    <x-ui.rating :value="3" />
                                    <x-ui.rating :value="4" showValue />
                                </div>
                            </div>
                            <!-- Sizes -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Sizes</h3>
                                <div class="flex flex-wrap items-center gap-6">
                                    <x-ui.rating :value="4" size="sm" readonly />
                                    <x-ui.rating :value="4" size="md" readonly />
                                    <x-ui.rating :value="4" size="lg" readonly />
                                </div>
                            </div>
                            <!-- Colors -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Colors</h3>
                                <div class="flex flex-wrap items-center gap-6">
                                    <x-ui.rating :value="4" color="amber" readonly />
                                    <x-ui.rating :value="4" color="primary" readonly />
                                </div>
                            </div>
                            <!-- Read Only -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Read Only (Display)</h3>
                                <div class="flex flex-wrap items-center gap-6">
                                    <x-ui.rating :value="5" readonly showValue />
                                    <x-ui.rating :value="3.5" readonly showValue />
                                    <x-ui.rating :value="0" readonly showValue />
                                </div>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Progress Section -->
            <section id="progress" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-chart-bar class="w-5 h-5" />
                    Progress Bars
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="space-y-6">
                            <!-- Basic -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Basic Progress</h3>
                                <div class="space-y-4">
                                    <x-ui.progress :value="25" />
                                    <x-ui.progress :value="50" />
                                    <x-ui.progress :value="75" />
                                    <x-ui.progress :value="100" />
                                </div>
                            </div>
                            <!-- With Labels -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">With Labels</h3>
                                <div class="space-y-4">
                                    <x-ui.progress :value="65" showLabel label="Upload Progress" />
                                    <x-ui.progress :value="30" :max="50" showLabel label="Tasks Completed" />
                                </div>
                            </div>
                            <!-- Sizes -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Sizes</h3>
                                <div class="space-y-4">
                                    <x-ui.progress :value="60" size="sm" />
                                    <x-ui.progress :value="60" size="md" />
                                    <x-ui.progress :value="60" size="lg" />
                                </div>
                            </div>
                            <!-- Variants -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Variants</h3>
                                <div class="space-y-4">
                                    <x-ui.progress :value="80" variant="primary" />
                                    <x-ui.progress :value="80" variant="success" />
                                    <x-ui.progress :value="80" variant="warning" />
                                    <x-ui.progress :value="80" variant="danger" />
                                    <x-ui.progress :value="80" variant="info" />
                                </div>
                            </div>
                            <!-- Striped & Animated -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Striped & Animated</h3>
                                <div class="space-y-4">
                                    <x-ui.progress :value="70" striped size="lg" />
                                    <x-ui.progress :value="70" striped animated size="lg" variant="success" />
                                </div>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Stepper Section -->
            <section id="stepper" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-list-bullet class="w-5 h-5" />
                    Stepper
                </h2>
                <div class="space-y-6">
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Default Stepper</h3>
                        </x-ui.card-header>
                        <x-ui.card-body>
                            <x-ui.stepper 
                                :steps="[
                                    ['title' => 'Account', 'description' => 'Create your account'],
                                    ['title' => 'Profile', 'description' => 'Setup your profile'],
                                    ['title' => 'Review', 'description' => 'Review and submit'],
                                ]" 
                                :current="2" 
                            />
                        </x-ui.card-body>
                    </x-ui.card>
                    
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Simple Stepper</h3>
                        </x-ui.card-header>
                        <x-ui.card-body>
                            <x-ui.stepper 
                                :steps="['Step 1', 'Step 2', 'Step 3', 'Step 4']" 
                                :current="3" 
                                variant="simple"
                            />
                        </x-ui.card-body>
                    </x-ui.card>
                </div>
            </section>

            <!-- Cards Section -->
            <section id="cards" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-rectangle-stack class="w-5 h-5" />
                    Cards
                </h2>
                <div class="space-y-6">
                    <!-- Basic Cards -->
                    <div>
                        <h3 class="text-sm font-medium text-primary-700 mb-3">Basic Cards</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <x-ui.card>
                                <x-ui.card-header>
                                    <h3 class="font-semibold text-primary-900">Default Card</h3>
                                </x-ui.card-header>
                                <x-ui.card-body>
                                    <p class="text-primary-600 text-sm">This is a basic card with header and body.</p>
                                </x-ui.card-body>
                            </x-ui.card>

                            <x-ui.card>
                                <x-ui.card-body>
                                    <h3 class="font-semibold text-primary-900 mb-2">Card with Footer</h3>
                                    <p class="text-primary-600 text-sm">Card content goes here.</p>
                                </x-ui.card-body>
                                <x-ui.card-footer>
                                    <x-ui.button size="sm">Action</x-ui.button>
                                </x-ui.card-footer>
                            </x-ui.card>

                            <x-ui.stats-card 
                                title="Total Users" 
                                value="1,234" 
                                icon="users"
                                trend="up"
                                trendValue="12%"
                            />
                        </div>
                    </div>
                    
                    <!-- Card Variants -->
                    <div>
                        <h3 class="text-sm font-medium text-primary-700 mb-3">Card Variants</h3>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <x-ui.card variant="default">
                                <x-ui.card-body>
                                    <h4 class="font-medium text-primary-900 mb-1">Default</h4>
                                    <p class="text-primary-500 text-sm">Standard card style</p>
                                </x-ui.card-body>
                            </x-ui.card>
                            
                            <x-ui.card variant="bordered">
                                <x-ui.card-body>
                                    <h4 class="font-medium text-primary-900 mb-1">Bordered</h4>
                                    <p class="text-primary-500 text-sm">Thicker border</p>
                                </x-ui.card-body>
                            </x-ui.card>
                            
                            <x-ui.card variant="elevated">
                                <x-ui.card-body>
                                    <h4 class="font-medium text-primary-900 mb-1">Elevated</h4>
                                    <p class="text-primary-500 text-sm">Larger shadow</p>
                                </x-ui.card-body>
                            </x-ui.card>
                            
                            <x-ui.card variant="outlined">
                                <x-ui.card-body>
                                    <h4 class="font-medium text-primary-900 mb-1">Outlined</h4>
                                    <p class="text-primary-500 text-sm">Transparent bg</p>
                                </x-ui.card-body>
                            </x-ui.card>
                        </div>
                    </div>
                    
                    <!-- Interactive Cards -->
                    <div>
                        <h3 class="text-sm font-medium text-primary-700 mb-3">Interactive / Clickable Cards</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <x-ui.card interactive>
                                <x-ui.card-body>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-primary-100 flex items-center justify-center">
                                            <x-heroicon-o-document-text class="w-5 h-5 text-primary-600" />
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-primary-900">Interactive Card</h4>
                                            <p class="text-primary-500 text-sm">Hover to see effect</p>
                                        </div>
                                    </div>
                                </x-ui.card-body>
                            </x-ui.card>
                            
                            <x-ui.card href="#cards" interactive>
                                <x-ui.card-body>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-primary-100 flex items-center justify-center">
                                            <x-heroicon-o-link class="w-5 h-5 text-primary-600" />
                                        </div>
                                        <div>
                                            <h4 class="font-medium text-primary-900">Link Card</h4>
                                            <p class="text-primary-500 text-sm">Click to navigate</p>
                                        </div>
                                    </div>
                                </x-ui.card-body>
                            </x-ui.card>
                            
                            <x-ui.card variant="flat">
                                <x-ui.card-body>
                                    <h4 class="font-medium text-primary-900 mb-1">Flat Card</h4>
                                    <p class="text-primary-500 text-sm">No border, subtle bg</p>
                                </x-ui.card-body>
                            </x-ui.card>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Lists Section -->
            <section id="lists" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-list-bullet class="w-5 h-5" />
                    Lists
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Bordered List -->
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Bordered List</h3>
                        </x-ui.card-header>
                        <x-ui.list variant="bordered" hoverable>
                            <x-ui.list-item 
                                icon="user" 
                                title="John Doe" 
                                description="john@example.com"
                            >
                                <x-slot:trailing>
                                    <x-ui.badge variant="success" size="sm">Active</x-ui.badge>
                                </x-slot:trailing>
                            </x-ui.list-item>
                            <x-ui.list-item 
                                icon="user" 
                                title="Jane Smith" 
                                description="jane@example.com"
                            >
                                <x-slot:trailing>
                                    <x-ui.badge variant="warning" size="sm">Pending</x-ui.badge>
                                </x-slot:trailing>
                            </x-ui.list-item>
                            <x-ui.list-item 
                                icon="user" 
                                title="Bob Wilson" 
                                description="bob@example.com"
                            >
                                <x-slot:trailing>
                                    <x-ui.badge size="sm">Inactive</x-ui.badge>
                                </x-slot:trailing>
                            </x-ui.list-item>
                        </x-ui.list>
                    </x-ui.card>

                    <!-- Divided List with Actions -->
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">List with Actions</h3>
                        </x-ui.card-header>
                        <x-ui.card-body class="p-0">
                            <x-ui.list variant="divided">
                                <x-ui.list-item 
                                    icon="document-text" 
                                    title="Project Report.pdf" 
                                    description="2.4 MB • Updated 2 hours ago"
                                >
                                    <x-slot:trailing>
                                        <x-ui.button variant="ghost" size="sm" icon>
                                            <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                                        </x-ui.button>
                                    </x-slot:trailing>
                                </x-ui.list-item>
                                <x-ui.list-item 
                                    icon="photo" 
                                    title="Design Assets.zip" 
                                    description="15.8 MB • Updated yesterday"
                                >
                                    <x-slot:trailing>
                                        <x-ui.button variant="ghost" size="sm" icon>
                                            <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                                        </x-ui.button>
                                    </x-slot:trailing>
                                </x-ui.list-item>
                                <x-ui.list-item 
                                    icon="code-bracket" 
                                    title="Source Code.tar.gz" 
                                    description="8.2 MB • Updated 3 days ago"
                                >
                                    <x-slot:trailing>
                                        <x-ui.button variant="ghost" size="sm" icon>
                                            <x-heroicon-o-arrow-down-tray class="w-4 h-4" />
                                        </x-ui.button>
                                    </x-slot:trailing>
                                </x-ui.list-item>
                            </x-ui.list>
                        </x-ui.card-body>
                    </x-ui.card>
                </div>
            </section>

            <!-- Tables Section -->
            <section id="tables" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-table-cells class="w-5 h-5" />
                    Tables
                </h2>
                <div class="space-y-6">
                    <!-- Basic Table -->
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Basic Table</h3>
                        </x-ui.card-header>
                        <div class="overflow-x-auto">
                            <x-ui.table>
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>John Doe</td>
                                        <td>john@example.com</td>
                                        <td>Admin</td>
                                        <td><x-ui.badge variant="success" size="sm">Active</x-ui.badge></td>
                                    </tr>
                                    <tr>
                                        <td>Jane Smith</td>
                                        <td>jane@example.com</td>
                                        <td>User</td>
                                        <td><x-ui.badge variant="warning" size="sm">Pending</x-ui.badge></td>
                                    </tr>
                                    <tr>
                                        <td>Bob Wilson</td>
                                        <td>bob@example.com</td>
                                        <td>User</td>
                                        <td><x-ui.badge size="sm">Inactive</x-ui.badge></td>
                                    </tr>
                                </tbody>
                            </x-ui.table>
                        </div>
                    </x-ui.card>

                    <!-- Striped & Hover Table -->
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Striped & Hover Table</h3>
                        </x-ui.card-header>
                        <div class="overflow-x-auto">
                            <x-ui.table striped hover>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#001</td>
                                        <td>Laptop Pro</td>
                                        <td>Electronics</td>
                                        <td>$1,299.00</td>
                                        <td>45</td>
                                    </tr>
                                    <tr>
                                        <td>#002</td>
                                        <td>Wireless Mouse</td>
                                        <td>Accessories</td>
                                        <td>$49.99</td>
                                        <td>120</td>
                                    </tr>
                                    <tr>
                                        <td>#003</td>
                                        <td>USB-C Hub</td>
                                        <td>Accessories</td>
                                        <td>$79.99</td>
                                        <td>85</td>
                                    </tr>
                                    <tr>
                                        <td>#004</td>
                                        <td>Monitor 27"</td>
                                        <td>Electronics</td>
                                        <td>$399.00</td>
                                        <td>22</td>
                                    </tr>
                                </tbody>
                            </x-ui.table>
                        </div>
                    </x-ui.card>

                    <!-- Compact & Bordered Table -->
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Compact & Bordered Table</h3>
                        </x-ui.card-header>
                        <div class="overflow-x-auto">
                            <x-ui.table compact bordered>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>2024-01-15</td>
                                        <td>Payment received</td>
                                        <td class="text-green-600">+$500.00</td>
                                    </tr>
                                    <tr>
                                        <td>2024-01-14</td>
                                        <td>Subscription fee</td>
                                        <td class="text-red-600">-$29.99</td>
                                    </tr>
                                    <tr>
                                        <td>2024-01-12</td>
                                        <td>Refund processed</td>
                                        <td class="text-green-600">+$15.00</td>
                                    </tr>
                                </tbody>
                            </x-ui.table>
                        </div>
                    </x-ui.card>

                    <!-- Table Helper Components -->
                    <x-ui.card>
                        <x-ui.card-header>
                            <h3 class="font-medium text-primary-900">Table Helper Components</h3>
                        </x-ui.card-header>
                        <x-ui.card-body>
                            <div class="space-y-6">
                                <!-- Showing Count -->
                                <div>
                                    <h4 class="text-sm font-medium text-primary-700 mb-2">Showing Count</h4>
                                    <x-ui.showing-count :from="1" :to="10" :total="156" />
                                </div>
                                
                                <!-- Per Page Select -->
                                <div>
                                    <h4 class="text-sm font-medium text-primary-700 mb-2">Per Page Select</h4>
                                    <x-ui.per-page-select :options="[10, 25, 50, 100]" :selected="25" />
                                </div>
                                
                                <!-- Static Pagination Preview -->
                                <div>
                                    <h4 class="text-sm font-medium text-primary-700 mb-2">Pagination (Static Preview)</h4>
                                    <p class="text-xs text-primary-500 mb-3">Note: Pagination requires a Laravel paginator object. Below is a visual representation.</p>
                                    <nav class="flex items-center gap-1">
                                        <button class="pagination-btn pagination-btn-disabled" disabled>
                                            <x-heroicon-o-chevron-left class="w-4 h-4" />
                                        </button>
                                        <button class="pagination-btn pagination-btn-active">1</button>
                                        <button class="pagination-btn">2</button>
                                        <button class="pagination-btn">3</button>
                                        <span class="pagination-ellipsis">...</span>
                                        <button class="pagination-btn">10</button>
                                        <button class="pagination-btn">
                                            <x-heroicon-o-chevron-right class="w-4 h-4" />
                                        </button>
                                    </nav>
                                </div>
                            </div>
                        </x-ui.card-body>
                    </x-ui.card>
                </div>
            </section>

            <!-- Badges Section -->
            <section id="badges" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-tag class="w-5 h-5" />
                    Badges
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Variants</h3>
                                <div class="flex flex-wrap gap-2">
                                    <x-ui.badge>Default</x-ui.badge>
                                    <x-ui.badge variant="primary">Primary</x-ui.badge>
                                    <x-ui.badge variant="success">Success</x-ui.badge>
                                    <x-ui.badge variant="warning">Warning</x-ui.badge>
                                    <x-ui.badge variant="danger">Danger</x-ui.badge>
                                    <x-ui.badge variant="info">Info</x-ui.badge>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Sizes</h3>
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-ui.badge size="sm">Small</x-ui.badge>
                                    <x-ui.badge size="md">Medium</x-ui.badge>
                                    <x-ui.badge size="lg">Large</x-ui.badge>
                                </div>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Alerts Section -->
            <section id="alerts" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-bell-alert class="w-5 h-5" />
                    Alerts
                </h2>
                <div class="space-y-4">
                    <x-ui.alert type="info" title="Information">
                        This is an informational alert message.
                    </x-ui.alert>
                    <x-ui.alert type="success" title="Success">
                        Your action was completed successfully.
                    </x-ui.alert>
                    <x-ui.alert type="warning" title="Warning">
                        Please review before proceeding.
                    </x-ui.alert>
                    <x-ui.alert type="danger" title="Error">
                        Something went wrong. Please try again.
                    </x-ui.alert>
                </div>
            </section>

            <!-- Toasts Section -->
            <section id="toasts" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-chat-bubble-bottom-center-text class="w-5 h-5" />
                    Toasts / Notifications
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="space-y-6">
                            <!-- Trigger Buttons -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Trigger Dynamic Toasts</h3>
                                <p class="text-sm text-primary-500 mb-4">Click buttons to trigger toasts via Alpine.js events</p>
                                <div class="flex flex-wrap gap-3">
                                    <x-ui.button 
                                        variant="success" 
                                        x-data 
                                        @click="$dispatch('toast', { type: 'success', title: 'Success!', message: 'Your changes have been saved successfully.' })"
                                    >
                                        <x-heroicon-o-check-circle class="w-4 h-4" />
                                        Success Toast
                                    </x-ui.button>
                                    <x-ui.button 
                                        variant="danger" 
                                        x-data 
                                        @click="$dispatch('toast', { type: 'error', title: 'Error', message: 'Something went wrong. Please try again.' })"
                                    >
                                        <x-heroicon-o-exclamation-circle class="w-4 h-4" />
                                        Error Toast
                                    </x-ui.button>
                                    <x-ui.button 
                                        variant="outline" 
                                        x-data 
                                        @click="$dispatch('toast', { type: 'warning', title: 'Warning', message: 'Please review before proceeding.' })"
                                    >
                                        <x-heroicon-o-exclamation-triangle class="w-4 h-4" />
                                        Warning Toast
                                    </x-ui.button>
                                    <x-ui.button 
                                        variant="secondary" 
                                        x-data 
                                        @click="$dispatch('toast', { type: 'info', message: 'This is an informational message.' })"
                                    >
                                        <x-heroicon-o-information-circle class="w-4 h-4" />
                                        Info Toast
                                    </x-ui.button>
                                </div>
                            </div>
                            
                            <!-- Custom Duration -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Custom Duration</h3>
                                <div class="flex flex-wrap gap-3">
                                    <x-ui.button 
                                        variant="outline" 
                                        size="sm"
                                        x-data 
                                        @click="$dispatch('toast', { type: 'info', message: 'Quick toast (2s)', duration: 2000 })"
                                    >
                                        2 seconds
                                    </x-ui.button>
                                    <x-ui.button 
                                        variant="outline" 
                                        size="sm"
                                        x-data 
                                        @click="$dispatch('toast', { type: 'info', message: 'Default toast (5s)', duration: 5000 })"
                                    >
                                        5 seconds
                                    </x-ui.button>
                                    <x-ui.button 
                                        variant="outline" 
                                        size="sm"
                                        x-data 
                                        @click="$dispatch('toast', { type: 'info', message: 'Long toast (10s)', duration: 10000 })"
                                    >
                                        10 seconds
                                    </x-ui.button>
                                    <x-ui.button 
                                        variant="outline" 
                                        size="sm"
                                        x-data 
                                        @click="$dispatch('toast', { type: 'warning', title: 'Persistent', message: 'This toast won\\'t auto-dismiss', duration: 0 })"
                                    >
                                        No auto-dismiss
                                    </x-ui.button>
                                </div>
                            </div>

                            <!-- Inline Static Toasts -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Inline Static Toasts</h3>
                                <div class="space-y-3 max-w-md">
                                    <x-ui.toast type="success" title="Success!" message="Your profile has been updated." />
                                    <x-ui.toast type="error" title="Error" message="Failed to save changes." />
                                    <x-ui.toast type="warning" message="Your session will expire in 5 minutes." />
                                    <x-ui.toast type="info" title="Tip" message="You can drag and drop files to upload." />
                                </div>
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Notifications Section -->
            <section id="notifications" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-bell class="w-5 h-5" />
                    Notifications (with Actions)
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <p class="text-sm text-primary-500 mb-6">Unlike toasts, notifications are more prominent and support action buttons for user interaction.</p>
                        <div class="space-y-4">
                            <!-- Info with actions -->
                            <x-ui.notification type="info" title="New Update Available">
                                Version 2.0 is ready to install with new features and improvements.
                                <x-slot:actions>
                                    <x-ui.button size="sm" variant="primary">Update Now</x-ui.button>
                                    <x-ui.button size="sm" variant="ghost">Remind Later</x-ui.button>
                                </x-slot:actions>
                            </x-ui.notification>
                            
                            <!-- Success with action -->
                            <x-ui.notification type="success" title="Payment Successful">
                                Your payment of $99.00 has been processed. A receipt has been sent to your email.
                                <x-slot:actions>
                                    <x-ui.button size="sm" variant="success">View Receipt</x-ui.button>
                                </x-slot:actions>
                            </x-ui.notification>
                            
                            <!-- Warning with actions -->
                            <x-ui.notification type="warning" title="Storage Almost Full">
                                You've used 90% of your storage. Consider upgrading your plan or removing unused files.
                                <x-slot:actions>
                                    <x-ui.button size="sm" class="bg-amber-600 hover:bg-amber-700 text-white">Upgrade Plan</x-ui.button>
                                    <x-ui.button size="sm" variant="ghost" class="text-amber-700 hover:text-amber-800">Manage Storage</x-ui.button>
                                </x-slot:actions>
                            </x-ui.notification>
                            
                            <!-- Error with actions -->
                            <x-ui.notification type="error" title="Sync Failed">
                                Unable to sync your data. Please check your connection and try again.
                                <x-slot:actions>
                                    <x-ui.button size="sm" variant="danger">Retry Sync</x-ui.button>
                                    <x-ui.button size="sm" variant="ghost" class="text-red-700 hover:text-red-800">View Details</x-ui.button>
                                </x-slot:actions>
                            </x-ui.notification>
                            
                            <!-- Simple without actions -->
                            <x-ui.notification type="info" title="Tip">
                                You can customize your dashboard by dragging and dropping widgets.
                            </x-ui.notification>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Modals Section -->
            <section id="modals" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-window class="w-5 h-5" />
                    Modals
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="flex flex-wrap gap-3">
                            <x-ui.button wire:click="openModal">Open Modal</x-ui.button>
                            <x-ui.button variant="danger" wire:click="openConfirmModal">Open Confirm Dialog</x-ui.button>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- File Upload Section -->
            <section id="file-upload" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-cloud-arrow-up class="w-5 h-5" />
                    File Upload
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-ui.label>Default Upload</x-ui.label>
                                <x-ui.file-upload wire:model="fileUpload" class="mt-2" />
                            </div>
                            <div>
                                <x-ui.label>Compact Upload</x-ui.label>
                                <x-ui.file-upload compact accept="image/*" hint="Images only" class="mt-2" />
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Tag Input Section -->
            <section id="tag-input" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-tag class="w-5 h-5" />
                    Tag Input
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-ui.label>Basic Tag Input</x-ui.label>
                                <x-ui.tag-input 
                                    :tags="['Laravel', 'PHP']" 
                                    placeholder="Add tags..."
                                    class="mt-2"
                                />
                            </div>
                            <div>
                                <x-ui.label>With Max Tags (5)</x-ui.label>
                                <x-ui.tag-input 
                                    :tags="['Design', 'UI', 'UX']" 
                                    :maxTags="5"
                                    placeholder="Add up to 5 tags..."
                                    class="mt-2"
                                />
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Timeline Section -->
            <section id="timeline" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-clock class="w-5 h-5" />
                    Timeline
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <x-ui.timeline>
                            <x-ui.timeline-item 
                                icon="check-circle" 
                                color="success" 
                                title="Order Placed" 
                                time="2 hours ago"
                            >
                                Your order #12345 has been placed successfully.
                            </x-ui.timeline-item>
                            
                            <x-ui.timeline-item 
                                icon="truck" 
                                color="info" 
                                title="Shipped" 
                                time="1 hour ago"
                            >
                                Your package is on its way. Tracking: ABC123456.
                            </x-ui.timeline-item>
                            
                            <x-ui.timeline-item 
                                icon="map-pin" 
                                color="warning" 
                                title="Out for Delivery" 
                                time="30 mins ago"
                            >
                                Package is out for delivery in your area.
                            </x-ui.timeline-item>
                            
                            <x-ui.timeline-item 
                                color="primary" 
                                title="Delivery Expected" 
                                time="Today"
                                :last="true"
                            >
                                Expected delivery by end of day.
                            </x-ui.timeline-item>
                        </x-ui.timeline>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Breadcrumbs Section -->
            <section id="breadcrumbs" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-home class="w-5 h-5" />
                    Breadcrumbs
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="space-y-6">
                            <!-- Chevron Separator -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Chevron Separator (Default)</h3>
                                <x-ui.breadcrumbs :items="[
                                    ['label' => 'Home', 'href' => '/', 'icon' => 'home'],
                                    ['label' => 'Products', 'href' => '#'],
                                    ['label' => 'Electronics', 'href' => '#'],
                                    ['label' => 'Laptops'],
                                ]" />
                            </div>
                            <!-- Slash Separator -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Slash Separator</h3>
                                <x-ui.breadcrumbs 
                                    separator="slash"
                                    :items="[
                                        ['label' => 'Dashboard', 'href' => '#'],
                                        ['label' => 'Settings', 'href' => '#'],
                                        ['label' => 'Profile'],
                                    ]" 
                                />
                            </div>
                            <!-- Arrow Separator -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Arrow Separator</h3>
                                <x-ui.breadcrumbs 
                                    separator="arrow"
                                    :items="[
                                        ['label' => 'Admin', 'href' => '#'],
                                        ['label' => 'Users', 'href' => '#'],
                                        ['label' => 'Edit User'],
                                    ]" 
                                />
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>

            <!-- Misc Section -->
            <section id="misc" class="scroll-mt-20">
                <h2 class="text-lg font-semibold text-primary-900 mb-4 flex items-center gap-2">
                    <x-heroicon-o-squares-plus class="w-5 h-5" />
                    Miscellaneous
                </h2>
                <x-ui.card>
                    <x-ui.card-body>
                        <div class="space-y-6">
                            <!-- Tooltips -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Tooltips</h3>
                                <div class="flex flex-wrap gap-3">
                                    <x-ui.tooltip text="This is a tooltip">
                                        <x-ui.button variant="outline" size="sm">Hover me</x-ui.button>
                                    </x-ui.tooltip>
                                </div>
                            </div>
                            <!-- Spinner -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Spinners</h3>
                                <div class="flex flex-wrap items-center gap-4">
                                    <x-ui.spinner size="sm" />
                                    <x-ui.spinner size="md" />
                                    <x-ui.spinner size="lg" />
                                </div>
                            </div>
                            <!-- Skeleton -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Skeleton Loading</h3>
                                <div class="space-y-2 max-w-md">
                                    <x-ui.skeleton class="h-4 w-3/4" />
                                    <x-ui.skeleton class="h-4 w-full" />
                                    <x-ui.skeleton class="h-4 w-1/2" />
                                </div>
                            </div>
                            <!-- Divider -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Divider</h3>
                                <x-ui.divider />
                            </div>
                            <!-- Avatar -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Avatars</h3>
                                <div class="flex flex-wrap items-center gap-3">
                                    <x-ui.avatar size="sm" name="John Doe" />
                                    <x-ui.avatar size="md" name="Jane Smith" />
                                    <x-ui.avatar size="lg" name="Bob Wilson" />
                                </div>
                            </div>
                            <!-- Empty State -->
                            <div>
                                <h3 class="text-sm font-medium text-primary-700 mb-3">Empty State</h3>
                                <x-ui.empty-state 
                                    icon="inbox"
                                    title="No items found"
                                    description="Get started by creating your first item."
                                />
                            </div>
                        </div>
                    </x-ui.card-body>
                </x-ui.card>
            </section>
        </div>
    </div>

    <!-- Toast Container for dynamic toasts -->
    <x-ui.toast-container position="top-right" />

    <!-- Modal -->
    <x-ui.modal wire:model="showModal" title="Example Modal">
        <p class="text-primary-600">This is an example modal dialog. You can put any content here.</p>
        <x-slot:footer>
            <x-ui.button variant="outline" wire:click="closeModal">Cancel</x-ui.button>
            <x-ui.button wire:click="closeModal">Confirm</x-ui.button>
        </x-slot:footer>
    </x-ui.modal>

    <!-- Confirm Modal -->
    <x-ui.confirm-modal 
        :show="$showConfirmModal"
        title="Confirm Action"
        message="Are you sure you want to proceed with this action?"
        confirmText="Yes, proceed"
        confirmAction="confirmAction"
        closeAction="closeModals"
        variant="warning"
    />

    <x-ui.go-to-top />
</div>
