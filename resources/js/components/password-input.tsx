import { Eye, EyeOff } from 'lucide-react';
import type { ComponentProps, Ref } from 'react';
import { useState } from 'react';
import { Input } from '@/components/ui/input';
import { cn } from '@/lib/utils';

/**
 * 表示と非表示を切り替えられるパスワードの入力欄。
 * 目のボタンの色は、既定ではテーマの色。背景を固定した画面では toggleClassName で色を渡す
 */
export default function PasswordInput({
    className,
    toggleClassName,
    ref,
    ...props
}: Omit<ComponentProps<'input'>, 'type'> & {
    ref?: Ref<HTMLInputElement>;
    toggleClassName?: string;
}) {
    const [showPassword, setShowPassword] = useState(false);

    return (
        <div className="relative">
            <Input
                type={showPassword ? 'text' : 'password'}
                className={cn(className, 'pr-12')}
                ref={ref}
                {...props}
            />
            <button
                type="button"
                onClick={() => setShowPassword((prev) => !prev)}
                className={cn(
                    'text-muted-foreground hover:text-foreground focus-visible:ring-ring absolute inset-y-0 right-0 flex cursor-pointer items-center rounded-r-md px-3 focus-visible:ring-[3px] focus-visible:outline-none',
                    toggleClassName,
                )}
                aria-label={
                    showPassword ? 'パスワードを隠す' : 'パスワードを表示する'
                }
            >
                {showPassword ? (
                    <EyeOff className="size-5" />
                ) : (
                    <Eye className="size-5" />
                )}
            </button>
        </div>
    );
}
