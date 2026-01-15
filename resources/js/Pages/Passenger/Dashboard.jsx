import React from 'react';
import PassengerLayout from '@/Layouts/PassengerLayout';
import { Head, usePage } from '@inertiajs/react';

export default function Dashboard() {
    const { auth } = usePage().props;
    const user = auth.user;

    const greeting =
        new Date().getHours() < 12
            ? 'Good morning'
            : new Date().getHours() < 18
            ? 'Good afternoon'
            : 'Good evening';

    return (
        <PassengerLayout>
            <Head title="Dashboard" />
            <div className="bg-white shadow rounded-lg p-6 text-center">
                <h1 className="text-2xl font-bold mb-2">
                    {greeting}, {user.name}!
                </h1>
                <p className="text-gray-600 mb-4">Welcome to your passenger dashboard.</p>

                <a
                    href={route('passenger.tripsearch')}
                    className="inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700"
                >
                    Quick Book a Trip
                </a>
            </div>
        </PassengerLayout>
    );
}
