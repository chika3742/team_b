import { Head, Link, useForm } from '@inertiajs/react';
import type { SubmitEvent } from 'react';
import { Button } from '@/components/ui/button';
import { UserProfileFields } from '@/components/user-profile-fields';
import { show, update } from '@/routes/staff/users';
import type { FacilityOption } from '@/types';

type Props = {
    user: {
        id: number;
        user_card_id: string;
        name: string;
        phone: string | null;
        email: string | null;
        home_facility_id: number | null;
    };
    facilities: FacilityOption[];
};

/** 利用者の編集。利用者ID は直せないので、表示だけにする。見た目は利用者新規登録にそろえる */
export default function EditUser({ user, facilities }: Props) {
    const { data, setData, submit, processing, errors } = useForm({
        name: user.name,
        phone: user.phone ?? '',
        email: user.email ?? '',
        home_facility_id: user.home_facility_id?.toString() ?? '',
    });

    function save(event: SubmitEvent<HTMLFormElement>) {
        event.preventDefault();
        submit(update(user.id));
    }

    return (
        <>
            <Head title="利用者の編集" />

            <h1 className="text-2xl leading-9 font-bold lg:mt-14.75 lg:pl-1.5">
                利用者の編集
            </h1>

            <form
                onSubmit={save}
                autoComplete="off"
                className="mt-8 flex flex-col gap-9.75 lg:mt-12.5 lg:pr-5 lg:pl-1.5"
            >
                <dl className="ml-3">
                    <dt className="text-xl leading-7">利用者ID</dt>
                    <dd className="mt-2 text-lg font-bold tabular-nums">
                        {user.user_card_id}
                    </dd>
                </dl>

                <UserProfileFields
                    values={data}
                    errors={errors}
                    facilities={facilities}
                    onChange={(key, value) => setData(key, value)}
                />

                <div className="flex flex-col-reverse gap-4 sm:flex-row sm:justify-end">
                    <Link
                        href={show(user.id)}
                        className="border-library-subtle flex h-13 items-center justify-center rounded-lg border bg-white text-lg sm:w-43"
                    >
                        やめる
                    </Link>
                    <Button
                        type="submit"
                        disabled={processing}
                        className="bg-library-orange hover:bg-library-orange/90 h-13 rounded-lg text-lg font-bold text-white shadow-none sm:w-43"
                    >
                        保存
                    </Button>
                </div>
            </form>
        </>
    );
}
