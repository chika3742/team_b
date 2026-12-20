import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { cn } from '@/lib/utils';
import { store } from '@/routes/login';

type Props = {
    status?: string;
};

const labelClassName = 'ml-3 text-lg font-normal md:text-xl';

const inputClassName =
    'mt-0.75 h-12.5 rounded-lg border-library-subtle bg-white px-3 text-lg placeholder:text-[#cbcbcb] md:h-12.75 md:text-xl';

export default function Login({ status }: Props) {
    return (
        <>
            <Head title="ログイン" />

            <Form {...store.form()} resetOnSuccess={['password']}>
                {({ processing, errors }) => (
                    <>
                        <div>
                            <Label
                                htmlFor="user_card_id"
                                className={labelClassName}
                            >
                                利用者ID
                            </Label>
                            <Input
                                id="user_card_id"
                                type="text"
                                name="user_card_id"
                                required
                                autoFocus
                                autoComplete="username"
                                placeholder="利用者ID"
                                className={inputClassName}
                            />
                            <InputError
                                message={errors.user_card_id}
                                className="mt-2"
                            />
                        </div>

                        <div className="mt-10 md:mt-11.5">
                            <Label
                                htmlFor="password"
                                className={labelClassName}
                            >
                                パスワード
                            </Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                autoComplete="current-password"
                                placeholder="パスワード"
                                className={cn(inputClassName, 'pr-12')}
                            />
                            <InputError
                                message={errors.password}
                                className="mt-2"
                            />
                        </div>

                        <p className="mt-4 text-center text-sm text-balance md:mr-6.75 md:text-right md:text-base">
                            パスワードを忘れた場合は、窓口でお問い合わせください
                        </p>

                        <button
                            type="submit"
                            disabled={processing}
                            data-test="login-button"
                            className="bg-library-orange hover:bg-library-orange/90 mx-auto mt-12 flex h-9.5 w-46 items-center justify-center gap-2 rounded-sm text-base font-bold text-white disabled:opacity-60 md:mt-15 md:h-17.5 md:w-67.5 md:text-[28px]"
                        >
                            {processing && <Spinner />}
                            ログイン
                        </button>
                    </>
                )}
            </Form>

            {status && (
                <div className="mt-6 text-center text-base font-medium text-green-700">
                    {status}
                </div>
            )}
        </>
    );
}

Login.layout = {
    title: 'ログイン',
};
