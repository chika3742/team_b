import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';
import { update } from '@/routes/password/change';

type Props = {
    passwordRules: string;
};

const labelClassName = 'ml-3 text-lg font-normal md:text-xl';

const inputClassName =
    'mt-0.75 h-12.5 rounded-lg border-library-subtle bg-white px-3 pr-12 text-lg placeholder:text-[#cbcbcb] md:h-12.75 md:text-xl';

export default function ChangePassword({ passwordRules }: Props) {
    return (
        <>
            <Head title="パスワードの変更" />

            <Form
                {...update.form()}
                resetOnError={['password', 'password_confirmation']}
            >
                {({ processing, errors }) => (
                    <>
                        <div>
                            <Label
                                htmlFor="password"
                                className={labelClassName}
                            >
                                新しいパスワード
                            </Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                autoFocus
                                autoComplete="new-password"
                                placeholder="パスワード"
                                aria-describedby="password-hint"
                                passwordrules={passwordRules}
                                className={inputClassName}
                            />
                            <p
                                id="password-hint"
                                className="mt-1 ml-3 text-sm md:text-base"
                            >
                                8文字以上
                            </p>
                            <InputError
                                message={errors.password}
                                className="mt-2"
                            />
                        </div>

                        <div className="mt-3 md:mt-4.5">
                            <Label
                                htmlFor="password_confirmation"
                                className={labelClassName}
                            >
                                新しいパスワード（再入力）
                            </Label>
                            <PasswordInput
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autoComplete="new-password"
                                placeholder="パスワード"
                                passwordrules={passwordRules}
                                className={inputClassName}
                            />
                        </div>

                        <button
                            type="submit"
                            disabled={processing}
                            data-test="change-password-button"
                            className="bg-library-orange hover:bg-library-orange/90 mx-auto mt-12 flex h-9.5 w-46 items-center justify-center gap-2 rounded-sm text-base font-bold text-white disabled:opacity-60 md:mt-19.5 md:h-17.5 md:w-55.25 md:text-[28px]"
                        >
                            {processing && <Spinner />}
                            登録
                        </button>
                    </>
                )}
            </Form>

            <div className="mt-8 text-center">
                <TextLink
                    href={logout()}
                    as="button"
                    className="text-library-ink text-base"
                >
                    ログアウト
                </TextLink>
            </div>
        </>
    );
}

ChangePassword.layout = {
    title: 'パスワードの変更',
    description: '初回ログインのため、パスワードを設定してください。',
};
