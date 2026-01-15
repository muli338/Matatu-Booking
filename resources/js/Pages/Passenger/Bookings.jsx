import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

export default function Bookings({ auth }) {
    return (
        <AuthenticatedLayout user={auth.user}>
            <Head title="My Bookings" />
            <div className="max-w-4xl mx-auto py-12 px-4">
                <h1 className="text-2xl font-bold text-gray-800 mb-6">My Bookings</h1>
                <p className="text-gray-600">Here you'll find a list of all your past and upcoming bookings.</p>
                {/* Future: Map over bookings list */}
            </div>
        </AuthenticatedLayout>
    );
}
