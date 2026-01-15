import { Link } from '@inertiajs/react';

export default function GuestLayout({ children }) {
    return (
        <div className="min-h-screen flex flex-col items-center justify-center bg-gray-100 px-4 py-8 sm:px-6 lg:px-8">
            <div className="sm:mx-auto sm:w-full sm:max-w-md text-center">
                <Link href="/">
                    <img
                        src="/images/MTN-Sacco.png"
                        alt="Sacco Logo"
                        className="mx-auto h-24 w-auto"
                    />
                </Link>
                <h2 className="mt-4 text-2xl font-bold tracking-tight text-gray-900">
                    Welcome to MTN Sacco Booking System
                </h2>
                <p className="mt-1 text-sm text-gray-600">
                    Please log in to continue
                </p>
            </div>

            <div className="mt-6 sm:mx-auto sm:w-full sm:max-w-md">
                <div className="bg-white py-8 px-6 shadow rounded-lg sm:px-10">
                    {children}
                </div>
            </div>
        </div>
    );
}
