import { Head, router, useForm } from '@inertiajs/react';
import type { SubmitEvent } from 'react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Field,
    inputClassName,
    UserProfileFields,
} from '@/components/user-profile-fields';
import {
    UserRegistrationCompleteDialog,
    UserRegistrationConfirmDialog,
} from '@/components/user-registration-dialogs';
import { cn } from '@/lib/utils';
import { create, store } from '@/routes/staff/users';
import type { FacilityOption, RegisteredUser } from '@/types';

type Props = {
    facilities: FacilityOption[];
    /** 登録した直後だけ届く */
    registered?: RegisteredUser;
};

/** 利用者新規登録。入力、確認、完了を1つのページで見せる。Figma の staff_register に合わせる */
export default function CreateUser({ facilities, registered }: Props) {
    const [isConfirming, setIsConfirming] = useState(false);
    // 確認の枠に入力した値を出し、枠の「登録」で送るので、<Form> ではなく useForm を使う
    const { data, setData, submit, processing, errors, clearErrors } = useForm({
        user_card_id: '',
        name: '',
        phone: '',
        email: '',
        home_facility_id: '',
    });

    const homeFacilityName =
        facilities.find(
            (facility) => String(facility.id) === data.home_facility_id,
        )?.name ?? null;

    function confirm(event: SubmitEvent<HTMLFormElement>) {
        event.preventDefault();
        clearErrors();
        setIsConfirming(true);
    }

    function register() {
        submit(store(), {
            // POST の URL に変わると、再読み込みでページが見つからなくなる
            preserveUrl: true,
            onFinish: () => setIsConfirming(false),
        });
    }

    /** 入力した内容と仮パスワードを消し、次の人を登録できるようにする */
    function startNext() {
        router.visit(create(), { replace: true });
    }

    return (
        <>
            <Head title="利用者新規登録" />

            <h1 className="text-2xl leading-9 font-bold lg:mt-14.75 lg:pl-1.5">
                利用者新規登録
            </h1>

            <form
                onSubmit={confirm}
                autoComplete="off"
                className="mt-8 flex flex-col gap-9.75 lg:mt-12.5 lg:pr-5 lg:pl-1.5"
            >
                <Field
                    id="user_card_id"
                    label="図書館カードの番号"
                    error={errors.user_card_id}
                    isRequired
                >
                    <Input
                        id="user_card_id"
                        name="user_card_id"
                        inputMode="numeric"
                        maxLength={20}
                        required
                        value={data.user_card_id}
                        onChange={(event) =>
                            setData('user_card_id', event.target.value)
                        }
                        aria-invalid={errors.user_card_id ? true : undefined}
                        aria-describedby="user_card_id-error"
                        className={cn(inputClassName, 'max-w-125')}
                    />
                </Field>

                <UserProfileFields
                    values={data}
                    errors={errors}
                    facilities={facilities}
                    onChange={(key, value) => setData(key, value)}
                />

                <Button
                    type="submit"
                    className="bg-library-orange hover:bg-library-orange/90 h-13 w-full self-end rounded-lg text-lg font-bold text-white shadow-none sm:w-43"
                >
                    登録
                </Button>
            </form>

            <UserRegistrationConfirmDialog
                isOpen={isConfirming && !registered}
                user={{ ...data, home_facility_name: homeFacilityName }}
                processing={processing}
                onBack={() => setIsConfirming(false)}
                onConfirm={register}
            />
            {registered && (
                <UserRegistrationCompleteDialog
                    user={registered}
                    onComplete={startNext}
                />
            )}
        </>
    );
}
