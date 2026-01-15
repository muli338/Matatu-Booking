import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

export default function Notifications({ auth }) {
    return (
        <AuthenticatedLayout user={auth.user}>
            <Head title="Notifications" />
            <div className="max-w-3xl mx-auto py-12 px-4">
                <h1 className="text-2xl font-bold text-gray-800 mb-6">Notifications</h1>
                <p className="text-gray-600">You will see alerts about new trips, booking updates, and system messages here.</p>
                {/* Future: List of notifications */}
            </div>
        </AuthenticatedLayout>
    );
}
