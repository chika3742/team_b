import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import { home } from '@/routes';

export default function Home() {
    return (
        <>
            <Head title="トップページ" />

            <div className="p-4">
                <Heading title="トップページ" description="準備中です" />
            </div>
        </>
    );
}

Home.layout = {
    breadcrumbs: [
        {
            title: 'トップページ',
            href: home(),
        },
    ],
};
