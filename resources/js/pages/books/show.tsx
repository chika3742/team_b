import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import { index } from '@/routes/books';

export default function BooksShow(props: Record<string, unknown>) {
    return (
        <>
            <Head title="図書詳細" />

            <div className="p-4">
                <Heading title="図書詳細" description="仮ページです" />
                <pre className="overflow-auto text-xs">
                    {JSON.stringify(props, null, 2)}
                </pre>
            </div>
        </>
    );
}

BooksShow.layout = {
    breadcrumbs: [
        {
            title: '図書検索',
            href: index(),
        },
    ],
};
