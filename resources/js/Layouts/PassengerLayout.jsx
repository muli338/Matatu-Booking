import React from 'react';
import { Link, usePage } from '@inertiajs/react';
import { HomeIcon, ClipboardListIcon, SearchIcon, UserCircleIcon, BellIcon } from '@heroicons/react/outline';

export default function PassengerLayout({ children }) {
    const { auth } = usePage().props;

    return (
        <div className="min-h-screen flex bg-gray-100">
            {/* Sidebar */}
            <aside className="w-64 bg-white shadow-lg hidden md:block">
                <div className="p-6 border-b text-xl font-bold text-blue-700">
                    Passenger Panel
                </div>
                <nav className="p-4 space-y-3 text-gray-700">
                    <NavLink href={route('passenger.dashboard')} label="Home" icon={HomeIcon} />
                    <NavLink href={route('passenger.bookings')} label="Bookings" icon={ClipboardListIcon} />
                    <NavLink href={route('passenger.tripsearch')} label="Trip Search" icon={SearchIcon} />
                    <NavLink href={route('passenger.profile')} label="Profile" icon={UserCircleIcon} />
                    <NavLink href={route('passenger.notifications')} label="Notifications" icon={BellIcon} />

                    <form method="POST" action={route('logout')}>
                        <button
                            type="submit"
                            className="block w-full text-left px-3 py-2 rounded hover:bg-gray-100 text-red-600"
                        >
                            Logout
                        </button>
                    </form>
                </nav>
            </aside>

            {/* Main content */}
            <div className="flex-1 flex flex-col">
                {/* Topbar */}
                <header className="bg-white shadow p-4 md:hidden flex justify-between items-center">
                    <span className="text-lg font-semibold">Passenger Panel</span>
                    <form method="POST" action={route('logout')}>
                        <button className="text-red-600 text-sm hover:underline">Logout</button>
                    </form>
                </header>

                <main className="p-4">{children}</main>
            </div>
        </div>
    );
}



function NavLink({ href, label, icon: Icon }) {
    return (
        <Link
            href={href}
            className="flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100"
        >
            <Icon className="h-5 w-5 text-gray-600" />
            {label}
        </Link>
    );
}

