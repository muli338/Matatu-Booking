import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

export default function Profile({ auth }) {
    return (
        <AuthenticatedLayout user={auth.user}>
            <Head title="Profile" />
            <div className="max-w-3xl mx-auto py-12 px-4">
                <h1 className="text-2xl font-bold text-gray-800 mb-6">My Profile</h1>
                <p className="text-gray-600">Update your account details, password, and preferences.</p>
                {/* Future: Form for updating user profile */}
            </div>
        </AuthenticatedLayout>
    );
}
