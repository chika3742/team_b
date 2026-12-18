import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import { home } from '@/routes';

export default function Home(props: Record<string, unknown>) {
    return (
        <>
            <Head title="トップページ" />

            <div className="p-4">
                <Heading title="トップページ" description="仮ページです" />
                <pre className="overflow-auto text-xs">
                    {JSON.stringify(props, null, 2)}
                </pre>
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
