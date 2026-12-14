import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import { mypage } from '@/routes';

export default function Mypage() {
    return (
        <>
            <Head title="マイページ" />

            <div className="p-4">
                <Heading title="マイページ" description="準備中です" />
            </div>
        </>
    );
}

Mypage.layout = {
    breadcrumbs: [
        {
            title: 'マイページ',
            href: mypage(),
        },
    ],
};
