import { Head, router, useForm } from '@inertiajs/react';
import type { ReactNode, SubmitEvent } from 'react';
import { useState } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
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

const inputClassName =
    'border-library-subtle h-12.5 rounded-lg bg-white text-lg shadow-none md:text-lg dark:bg-white';

/** 一度選んだよく使う館を取り消す選択肢の値。Select は空文字を値にできない */
const noFacilityValue = 'none';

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
                    label="利用者ID"
                    hint="図書館カードの番号"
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
                        aria-describedby="user_card_id-hint user_card_id-error"
                        className={cn(inputClassName, 'max-w-125')}
                    />
                </Field>

                <Field
                    id="name"
                    label="名前"
                    hint="姓と名の間に半角スペースを入れてください（例：山田 花子）"
                    error={errors.name}
                    isRequired
                >
                    <Input
                        id="name"
                        name="name"
                        maxLength={255}
                        required
                        value={data.name}
                        onChange={(event) =>
                            setData('name', event.target.value)
                        }
                        aria-invalid={errors.name ? true : undefined}
                        aria-describedby="name-hint name-error"
                        className={cn(inputClassName, 'max-w-125')}
                    />
                </Field>

                <Field
                    id="phone"
                    label="電話番号"
                    hint="ハイフン（-）を入れてください（例：090-1234-5678）"
                    error={errors.phone}
                    isRequired
                >
                    <Input
                        id="phone"
                        name="phone"
                        type="tel"
                        maxLength={20}
                        required
                        value={data.phone}
                        onChange={(event) =>
                            setData('phone', event.target.value)
                        }
                        aria-invalid={errors.phone ? true : undefined}
                        aria-describedby="phone-hint phone-error"
                        className={cn(inputClassName, 'max-w-125')}
                    />
                </Field>

                <Field id="email" label="メールアドレス" error={errors.email}>
                    <Input
                        id="email"
                        name="email"
                        type="email"
                        maxLength={255}
                        value={data.email}
                        onChange={(event) =>
                            setData('email', event.target.value)
                        }
                        aria-invalid={errors.email ? true : undefined}
                        aria-describedby="email-error"
                        className={inputClassName}
                    />
                </Field>

                <Field
                    id="home_facility_id"
                    label="よく使う館"
                    hint="予約の受け取り館に、最初から選ばれます"
                    error={errors.home_facility_id}
                >
                    <Select
                        name="home_facility_id"
                        value={data.home_facility_id}
                        onValueChange={(value) =>
                            setData(
                                'home_facility_id',
                                value === noFacilityValue ? '' : value,
                            )
                        }
                    >
                        <SelectTrigger
                            id="home_facility_id"
                            aria-invalid={
                                errors.home_facility_id ? true : undefined
                            }
                            aria-describedby="home_facility_id-hint home_facility_id-error"
                            className={cn(
                                inputClassName,
                                'data-[placeholder]:text-library-ink-muted [&_svg]:text-library-ink w-full max-w-125 data-[size=default]:h-12.5 dark:hover:bg-white [&_svg]:opacity-100',
                            )}
                        >
                            <SelectValue placeholder="選んでください" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                value={noFacilityValue}
                                className="py-2.5 text-lg"
                            >
                                選ばない
                            </SelectItem>
                            {facilities.map((facility) => (
                                <SelectItem
                                    key={facility.id}
                                    value={String(facility.id)}
                                    className="py-2.5 text-lg"
                                >
                                    {facility.name}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                </Field>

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

type FieldProps = {
    id: string;
    label: string;
    hint?: string;
    error?: string;
    isRequired?: boolean;
    children: ReactNode;
};

function Field({
    id,
    label,
    hint,
    error,
    isRequired = false,
    children,
}: FieldProps) {
    return (
        <div>
            <div className="mb-3.5 ml-3 flex items-center gap-3.5">
                <Label htmlFor={id} className="text-xl leading-7 font-normal">
                    {label}
                </Label>
                <span
                    className={cn(
                        'rounded-sm px-2.5 py-1 text-base leading-5.25 text-white',
                        isRequired
                            ? 'bg-library-required'
                            : 'bg-library-ink-muted',
                    )}
                >
                    {isRequired ? '必須' : '任意'}
                </span>
            </div>
            {children}
            {hint && (
                <p
                    id={`${id}-hint`}
                    className="text-library-ink-muted mt-2 ml-3 text-base"
                >
                    {hint}
                </p>
            )}
            <InputError
                id={`${id}-error`}
                message={error}
                className="mt-2 ml-3 text-base text-red-700 dark:text-red-700"
            />
        </div>
    );
}
