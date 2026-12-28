import type { ReactNode } from 'react';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { cn } from '@/lib/utils';
import type { FacilityOption } from '@/types';

export const inputClassName =
    'border-library-subtle h-12.5 rounded-lg bg-white text-lg shadow-none md:text-lg dark:bg-white';

/** 一度選んだよく使う館を取り消す選択肢の値。Select は空文字を値にできない */
const noFacilityValue = 'none';

/** 入力欄の値。何もないときは空文字にする */
type UserProfileValues = {
    name: string;
    phone: string;
    email: string;
    home_facility_id: string;
};

type UserProfileFieldsProps = {
    values: UserProfileValues;
    errors: Partial<Record<keyof UserProfileValues, string>>;
    facilities: FacilityOption[];
    onChange: (key: keyof UserProfileValues, value: string) => void;
};

/** 名前、電話番号、メールアドレス、よく使う館の入力欄。利用者の新規登録と編集で使う */
export function UserProfileFields({
    values,
    errors,
    facilities,
    onChange,
}: UserProfileFieldsProps) {
    return (
        <>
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
                    value={values.name}
                    onChange={(event) => onChange('name', event.target.value)}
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
                    value={values.phone}
                    onChange={(event) => onChange('phone', event.target.value)}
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
                    value={values.email}
                    onChange={(event) => onChange('email', event.target.value)}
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
                    value={values.home_facility_id}
                    onValueChange={(value) =>
                        onChange(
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

export function Field({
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
