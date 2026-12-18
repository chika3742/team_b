import { Head } from '@inertiajs/react';
import Heading from '@/components/heading';
import { index } from '@/routes/books';

export default function BooksIndex(props: Record<string, unknown>) {
    return (
        <>
            <Head title="図書検索" />

            <div className="p-4">
                <Heading title="図書検索" description="準備中です" />
                <pre className="overflow-auto text-xs">
                    {JSON.stringify(props, null, 2)}
                </pre>
            </div>
        </>
    );
}

BooksIndex.layout = {
    breadcrumbs: [
        {
            title: '図書検索',
            href: index(),
        },
    ],
};
