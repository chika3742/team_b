import { Head } from '@inertiajs/react';
import { DeliveryList } from '@/components/delivery-list';
import { OverdueLoanList } from '@/components/overdue-loan-list';
import type { Deliveries, OverdueLoan } from '@/types';

type Props = {
    overdue_loans: OverdueLoan[];
    deliveries: Deliveries;
};

export default function StaffDashboard({ overdue_loans, deliveries }: Props) {
    return (
        <>
            <Head title="職員トップ" />

            <OverdueLoanList loans={overdue_loans} />
            <DeliveryList deliveries={deliveries} />
        </>
    );
}
