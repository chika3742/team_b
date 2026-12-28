import { Form, Head, Link } from '@inertiajs/react';
import { Search } from 'lucide-react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index, show } from '@/routes/staff/users';

/** 一覧の1行。UserListResource の形に合わせる */
type UserRow = {
    id: number;
    user_card_id: string;
    name: string;
    phone: string | null;
    email: string | null;
    reservation_count: number;
};

/** paginate() を Resource の collection で包んだ形。使う項目だけを書く */
type PaginatedUsers = {
    data: UserRow[];
    links: {
        prev: string | null;
        next: string | null;
    };
    meta: {
        from: number | null;
        to: number | null;
        total: number;
    };
};

type Props = {
    users: PaginatedUsers;
    keyword: string;
};

/** 利用者一覧。利用者ID の前方一致か、名前の部分一致で絞り込む。見た目は利用者新規登録にそろえる */
export default function UserIndex({ users, keyword }: Props) {
    return (
        <>
            <Head title="利用者一覧" />

            <h1 className="text-2xl leading-9 font-bold lg:mt-14.75 lg:pl-1.5">
                利用者一覧
            </h1>

            <Form
                action={index()}
                className="mt-8 lg:mt-12.5 lg:pr-5 lg:pl-1.5"
            >
                {({ errors, processing }) => (
                    <>
                        <Label
                            htmlFor="keyword"
                            className="mb-3.5 ml-3 block text-xl leading-7 font-normal"
                        >
                            図書館カードの番号か名前
                        </Label>
                        <div className="flex flex-col gap-3 sm:flex-row">
                            <Input
                                id="keyword"
                                name="keyword"
                                type="search"
                                maxLength={100}
                                defaultValue={keyword}
                                aria-invalid={errors.keyword ? true : undefined}
                                aria-describedby="keyword-error"
                                className="border-library-subtle h-12.5 max-w-125 rounded-lg bg-white text-lg shadow-none md:text-lg dark:bg-white"
                            />
                            <Button
                                type="submit"
                                disabled={processing}
                                className="bg-library-orange hover:bg-library-orange/90 h-12.5 rounded-lg px-6 text-lg font-bold text-white shadow-none"
                            >
                                <Search className="size-5" />
                                検索
                            </Button>
                        </div>
                        <InputError
                            id="keyword-error"
                            message={errors.keyword}
                            className="mt-2 ml-3 text-base text-red-700 dark:text-red-700"
                        />
                    </>
                )}
            </Form>

            <section
                aria-label="検索の結果"
                className="mt-9.75 lg:pr-5 lg:pl-1.5"
            >
                {users.data.length === 0 ? (
                    <p className="text-library-ink-muted ml-3 text-lg">
                        当てはまる利用者がいません
                    </p>
                ) : (
                    <>
                        <p className="text-library-ink-muted ml-3 text-base">
                            {users.meta.total}人中 {users.meta.from}〜
                            {users.meta.to}人目
                        </p>
                        <UserList users={users.data} />
                        <Pagination links={users.links} />
                    </>
                )}
            </section>
        </>
    );
}

/** スマートフォンでは1人ずつのカード、広い画面では表の形に並べる */
function UserList({ users }: { users: UserRow[] }) {
    return (
        <div className="mt-3.5">
            <div
                aria-hidden
                className="text-library-ink-muted hidden grid-cols-[10rem_1fr_11rem_6rem] gap-4 px-4 pb-2 text-base md:grid"
            >
                <span>利用者ID</span>
                <span>名前</span>
                <span>電話番号</span>
                <span className="text-right">予約中</span>
            </div>
            <ul className="flex flex-col gap-3">
                {users.map((user) => (
                    <li
                        key={user.id}
                        className="border-library-subtle grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 rounded-lg border bg-white px-4 py-3 text-lg md:grid-cols-[10rem_1fr_11rem_6rem] md:items-center md:gap-4"
                    >
                        <span className="text-library-ink-muted text-base md:hidden">
                            利用者ID
                        </span>
                        <span className="tabular-nums">
                            {user.user_card_id}
                        </span>
                        <span className="text-library-ink-muted text-base md:hidden">
                            名前
                        </span>
                        <Link
                            href={show(user.id)}
                            className="font-bold underline underline-offset-4"
                        >
                            {user.name}
                        </Link>
                        <span className="text-library-ink-muted text-base md:hidden">
                            電話番号
                        </span>
                        <span className="tabular-nums">
                            {user.phone ?? 'なし'}
                        </span>
                        <span className="text-library-ink-muted text-base md:hidden">
                            予約中
                        </span>
                        <span className="tabular-nums md:text-right">
                            {user.reservation_count}件
                        </span>
                    </li>
                ))}
            </ul>
        </div>
    );
}

/** 前と次のページへのリンク。URL に検索の文字が残るので、絞り込んだまま移れる */
function Pagination({ links }: { links: PaginatedUsers['links'] }) {
    if (links.prev === null && links.next === null) {
        return null;
    }

    const linkClassName =
        'border-library-subtle rounded-lg border bg-white px-5 py-2.5 text-lg hover:bg-library-page/60';

    return (
        <nav
            aria-label="ページ送り"
            className="mt-6 flex justify-between gap-4"
        >
            {links.prev ? (
                <Link href={links.prev} className={linkClassName}>
                    前の20人
                </Link>
            ) : (
                <span />
            )}
            {links.next && (
                <Link href={links.next} className={linkClassName}>
                    次の20人
                </Link>
            )}
        </nav>
    );
}
