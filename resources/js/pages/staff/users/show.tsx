import { Head, Link, router } from '@inertiajs/react';
import { ChevronLeft } from 'lucide-react';
import type { ReactNode } from 'react';
import { useState } from 'react';
import {
    TemporaryPasswordCompleteDialog,
    TemporaryPasswordConfirmDialog,
} from '@/components/temporary-password-dialogs';
import { Button } from '@/components/ui/button';
import { edit, index, show } from '@/routes/staff/users';

/** UserDetailResource の形に合わせる */
type UserDetail = {
    id: number;
    user_card_id: string;
    name: string;
    phone: string | null;
    email: string | null;
    home_facility: { id: number; name: string } | null;
    must_change_password: boolean;
};

/** 予約1件。UserReservationResource の形に合わせる */
type UserReservation = {
    id: number;
    book: { id: number; title: string };
    receive_facility: { id: number; name: string };
    reserved_at: string;
};

type Props = {
    user: UserDetail;
    /** まだ受け取っていない予約。予約の古い順 */
    reservations: UserReservation[];
    /** 仮パスワードを発行した直後だけ届く */
    temporary_password?: string;
};

/** サーバーとブラウザで日付がずれないように、日本時間に決めて表示する */
const dateFormatter = new Intl.DateTimeFormat('ja-JP', {
    dateStyle: 'long',
    timeZone: 'Asia/Tokyo',
});

/** 利用者詳細。見た目は利用者一覧と利用者新規登録にそろえる */
export default function UserShow({
    user,
    reservations,
    temporary_password: temporaryPassword,
}: Props) {
    const [isConfirming, setIsConfirming] = useState(false);

    /** 「戻る」で仮パスワードがまた見えないよう、履歴ごと置き換える */
    function finishIssuing() {
        router.visit(show(user.id), { replace: true });
    }

    return (
        <>
            <Head title={`${user.name}さんの詳細`} />

            <div className="lg:mt-14.75 lg:pr-5 lg:pl-1.5">
                <Link
                    href={index()}
                    className="inline-flex items-center gap-1 py-2 text-lg underline underline-offset-4"
                >
                    <ChevronLeft aria-hidden className="size-5" />
                    利用者一覧へ戻る
                </Link>

                <div className="mt-3 flex flex-wrap items-center justify-between gap-4">
                    <h1 className="min-w-0 text-2xl leading-9 font-bold break-words">
                        {user.name}
                    </h1>
                    <div className="flex flex-wrap gap-3">
                        <Link
                            href={edit(user.id)}
                            className="border-library-subtle flex h-12.5 items-center rounded-lg border bg-white px-6 text-lg"
                        >
                            編集
                        </Link>
                        <Button
                            type="button"
                            onClick={() => setIsConfirming(true)}
                            className="border-library-subtle text-library-ink hover:bg-library-page h-12.5 rounded-lg border bg-white px-6 text-lg font-normal shadow-none"
                        >
                            パスワードを再設定
                        </Button>
                    </div>
                </div>

                {user.must_change_password && (
                    <p className="border-library-overdue-line bg-library-overdue mt-5 rounded-lg border px-4 py-3 text-lg">
                        まだ仮パスワードのままです
                    </p>
                )}

                <section aria-labelledby="profile-heading" className="mt-8">
                    <h2 id="profile-heading" className="text-xl font-bold">
                        利用者の情報
                    </h2>
                    <dl className="border-library-subtle divide-library-line mt-3.5 divide-y rounded-lg border bg-white px-4 text-lg">
                        <ProfileItem label="利用者ID">
                            {user.user_card_id}
                        </ProfileItem>
                        <ProfileItem label="電話番号">
                            {user.phone ?? 'なし'}
                        </ProfileItem>
                        <ProfileItem label="メールアドレス">
                            {user.email ?? 'なし'}
                        </ProfileItem>
                        <ProfileItem label="よく使う館">
                            {user.home_facility?.name ?? 'なし'}
                        </ProfileItem>
                    </dl>
                </section>

                <section
                    aria-labelledby="reservations-heading"
                    className="mt-9.75"
                >
                    <h2 id="reservations-heading" className="text-xl font-bold">
                        予約中の本
                    </h2>
                    {reservations.length === 0 ? (
                        <p className="text-library-ink-muted mt-3.5 text-lg">
                            予約中の本はありません
                        </p>
                    ) : (
                        <ul className="mt-3.5 flex flex-col gap-3">
                            {reservations.map((reservation) => (
                                <ReservationItem
                                    key={reservation.id}
                                    reservation={reservation}
                                />
                            ))}
                        </ul>
                    )}
                </section>
            </div>

            {isConfirming && (
                <TemporaryPasswordConfirmDialog
                    user={user}
                    onClose={() => setIsConfirming(false)}
                />
            )}
            {temporaryPassword && (
                <TemporaryPasswordCompleteDialog
                    user={user}
                    temporaryPassword={temporaryPassword}
                    onComplete={finishIssuing}
                />
            )}
        </>
    );
}

function ProfileItem({
    label,
    children,
}: {
    label: string;
    children: ReactNode;
}) {
    return (
        <div className="grid gap-x-4 gap-y-1 py-3 md:grid-cols-[10rem_1fr] md:items-center">
            <dt className="text-library-ink-muted text-base">{label}</dt>
            <dd className="min-w-0 break-words">{children}</dd>
        </div>
    );
}

function ReservationItem({ reservation }: { reservation: UserReservation }) {
    return (
        <li className="border-library-subtle rounded-lg border bg-white px-4 py-3">
            <p className="text-lg font-bold break-words">
                {reservation.book.title}
            </p>
            <p className="text-library-ink-muted mt-1 flex flex-wrap gap-x-6 gap-y-1 text-base">
                <span>受け取り館：{reservation.receive_facility.name}</span>
                <span>
                    予約した日：
                    {dateFormatter.format(new Date(reservation.reserved_at))}
                </span>
            </p>
        </li>
    );
}
