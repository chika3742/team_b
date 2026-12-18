import { Head } from '@inertiajs/react';
import { DeliveryList } from '@/components/delivery-list';
import { OverdueLoanList } from '@/components/overdue-loan-list';
import type { Deliveries, OverdueUser } from '@/types';

type Props = {
    overdue_users: OverdueUser[];
    deliveries: Deliveries;
};

export default function StaffDashboard({ overdue_users, deliveries }: Props) {
    return (
        <>
            <Head title="職員トップ" />

            <OverdueLoanList users={overdue_users} />
            <DeliveryList deliveries={deliveries} />
        </>
    );
}
