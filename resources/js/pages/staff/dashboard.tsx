import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import { dashboard } from '@/routes/staff';

export default function StaffDashboard() {
    return (
        <>
            <Head title="職員ダッシュボード" />

            <div className="p-4">
                <Heading title="職員ダッシュボード" description="準備中です" />
            </div>
        </>
    );
}

StaffDashboard.layout = {
    breadcrumbs: [
        {
            title: '職員ダッシュボード',
            href: dashboard(),
        },
    ],
};
