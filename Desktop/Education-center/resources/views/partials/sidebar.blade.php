<aside class="w-72 bg-slate-900 text-slate-200 flex flex-col">

    <!-- Logo -->
    <div class="h-16 flex items-center px-6 text-xl font-bold tracking-wide border-b border-slate-700">
        🎓 Education Center
    </div>

    <!-- Menu -->
    <nav class="flex-1 py-4">
        <ul class="space-y-1">

            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition rounded-r-full">
                    📊 <span class="ml-3">Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('students.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition rounded-r-full">
                    🎓 <span class="ml-3">Students</span>
                </a>
            </li>

            <li>
                <a href="{{ route('teachers.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition rounded-r-full">
                    👨‍🏫 <span class="ml-3">Teachers</span>
                </a>
            </li>

            <li>
                <a href="{{ route('classes.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition rounded-r-full">
                    🏫 <span class="ml-3">Classes</span>
                </a>
            </li>

            <li>
                <a href="{{ route('payments.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition rounded-r-full">
                    💳 <span class="ml-3">Payments</span>
                </a>
            </li>

            <li>
                <a href="{{ route('reports') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition rounded-r-full">
                    📈 <span class="ml-3">Reports</span>
                </a>
            </li>
            <li>
                <a href="{{ route('expenses.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition rounded-r-full">
                    📈 <span class="ml-3">Expenses</span>
                </a>
            </li>

            <!-- Users فقط برای Admin -->
            {{-- @role('Admin')
            <li>
                <a href="{{ route('users.index') }}" class="flex items-center px-6 py-3 hover:bg-slate-800 transition rounded-r-full">
                    👤 <span class="ml-3">Users</span>
                </a>
            </li>
            @endrole --}}

        </ul>
    </nav>

    <!-- Footer -->
    <div class="p-4 text-xs text-slate-400 border-t border-slate-700 text-center">
        © {{ date('Y') }} Education Center
    </div>
</aside>
