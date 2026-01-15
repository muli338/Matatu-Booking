import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

export default function TripSearch({ auth }) {
    return (
        <AuthenticatedLayout user={auth.user}>
            <Head title="Trip Search" />
            <div className="max-w-4xl mx-auto py-12 px-4">
                <h1 className="text-2xl font-bold text-gray-800 mb-6">Search Trips</h1>
                <p className="text-gray-600 mb-4">Use filters to find available matatus and book quickly.</p>
                {/* Future: Trip search form with filters */}
            </div>
        </AuthenticatedLayout>
    );
}
