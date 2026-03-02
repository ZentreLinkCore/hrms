# Shadcn-Vue UI Components

A collection of beautiful, accessible, and customizable Vue 3 components built with **Radix Vue** and **Tailwind CSS**.

## Features

✅ **Built with Radix Vue** - Unstyled, accessible components
✅ **Fully Typed** - TypeScript support out of the box
✅ **Customizable** - Tailwind CSS with CSS variables
✅ **Copy & Paste** - No package dependency, own the code
✅ **Dark Mode Ready** - Built-in dark mode support

## Available Components

### Form Components
- `Button` - Multiple variants (default, secondary, destructive, outline, ghost, link)
- `Input` - Text input with v-model support
- `Textarea` - Multi-line text input
- `Label` - Form labels
- `Checkbox` - Checkbox with checked states
- `Switch` - Toggle switch

### Layout Components
- `Card` - Card container
- `CardHeader` - Card header section
- `CardTitle` - Card title
- `CardDescription` - Card description
- `CardContent` - Card main content
- `CardFooter` - Card footer section
- `Separator` - Visual divider (horizontal/vertical)

### Display Components
- `Badge` - Status badges with variants
- `Avatar` - User avatars
- `AvatarImage` - Avatar image component
- `AvatarFallback` - Avatar fallback text
- `Skeleton` - Loading skeleton

### Feedback Components
- `Alert` - Alert messages
- `AlertTitle` - Alert title
- `AlertDescription` - Alert description

### Overlay Components
- `Dialog` - Modal dialog
- `DialogTrigger` - Dialog trigger button
- `DialogContent` - Dialog content container
- `DialogTitle` - Dialog title
- `DialogDescription` - Dialog description

## Installation

All dependencies are already installed in your project:

```json
{
  "radix-vue": "^1.9.17",
  "class-variance-authority": "^0.7.1",
  "clsx": "^2.1.1",
  "tailwind-merge": "^3.5.0"
}
```

## Usage

### Basic Example

```vue
<template>
  <Card>
    <CardHeader>
      <CardTitle>Welcome</CardTitle>
      <CardDescription>Get started with our components</CardDescription>
    </CardHeader>
    <CardContent>
      <div class="space-y-4">
        <div>
          <Label for="email">Email</Label>
          <Input id="email" v-model="email" type="email" placeholder="Enter email" />
        </div>
        <Button @click="handleSubmit">Submit</Button>
      </div>
    </CardContent>
  </Card>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
  Button,
  Input,
  Label,
} from '@/src/components/ui'

const email = ref('')

function handleSubmit() {
  console.log('Email:', email.value)
}
</script>
```

### Button Variants

```vue
<Button>Default</Button>
<Button variant="secondary">Secondary</Button>
<Button variant="destructive">Destructive</Button>
<Button variant="outline">Outline</Button>
<Button variant="ghost">Ghost</Button>
<Button variant="link">Link</Button>
```

### Button Sizes

```vue
<Button size="sm">Small</Button>
<Button size="default">Default</Button>
<Button size="lg">Large</Button>
<Button size="icon">
  <IconPlus />
</Button>
```

### Dialog Example

```vue
<Dialog>
  <DialogTrigger as-child>
    <Button>Open Dialog</Button>
  </DialogTrigger>
  <DialogContent>
    <DialogTitle>Confirm Action</DialogTitle>
    <DialogDescription>
      Are you sure you want to proceed?
    </DialogDescription>
    <div class="flex justify-end gap-4 mt-4">
      <Button variant="outline">Cancel</Button>
      <Button>Confirm</Button>
    </div>
  </DialogContent>
</Dialog>
```

### Form with Validation

```vue
<template>
  <form @submit.prevent="onSubmit" class="space-y-4">
    <div class="space-y-2">
      <Label for="username">Username</Label>
      <Input id="username" v-model="username" />
    </div>
    
    <div class="flex items-center space-x-2">
      <Checkbox id="terms" v-model:checked="acceptedTerms" />
      <Label for="terms">Accept terms and conditions</Label>
    </div>
    
    <Button type="submit">Register</Button>
  </form>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Button, Input, Label, Checkbox } from '@/src/components/ui'

const username = ref('')
const acceptedTerms = ref(false)

function onSubmit() {
  console.log({ username: username.value, acceptedTerms: acceptedTerms.value })
}
</script>
```

### Badge Usage

```vue
<Badge>Default</Badge>
<Badge variant="secondary">Secondary</Badge>
<Badge variant="destructive">Error</Badge>
<Badge variant="outline">Outline</Badge>
```

### Avatar Example

```vue
<Avatar>
  <AvatarImage src="https://github.com/shadcn.png" alt="Profile" />
  <AvatarFallback>JD</AvatarFallback>
</Avatar>
```

### Alert Messages

```vue
<Alert>
  <AlertTitle>Success!</AlertTitle>
  <AlertDescription>
    Your changes have been saved successfully.
  </AlertDescription>
</Alert>

<Alert variant="destructive">
  <AlertTitle>Error</AlertTitle>
  <AlertDescription>
    Something went wrong. Please try again.
  </AlertDescription>
</Alert>
```

## Customization

### Using the `cn` utility

The `cn` utility combines `clsx` and `tailwind-merge` to handle dynamic classes:

```vue
<script setup>
import { cn } from '@/src/components/ui/utils'

const isActive = ref(true)
</script>

<template>
  <div :class="cn('base-class', isActive && 'active-class', props.class)">
    Content
  </div>
</template>
```

### Custom Variants

You can create custom variants by extending the component variants files:

```typescript
// button-variants.ts
export const buttonVariants = cva(
  'base-styles...',
  {
    variants: {
      variant: {
        default: '...',
        custom: 'bg-purple-500 hover:bg-purple-600', // Your custom variant
      },
    },
  },
)
```

## Theme Configuration

The components use CSS variables for theming. Configure them in your Tailwind config:

```js
// tailwind.config.js
module.exports = {
  theme: {
    extend: {
      colors: {
        border: 'hsl(var(--border))',
        input: 'hsl(var(--input))',
        ring: 'hsl(var(--ring))',
        background: 'hsl(var(--background))',
        foreground: 'hsl(var(--foreground))',
        primary: {
          DEFAULT: 'hsl(var(--primary))',
          foreground: 'hsl(var(--primary-foreground))',
        },
        // ... more colors
      },
    },
  },
}
```

## Demo

Check out the component demo at:
`/resources/views/web/src/examples/ComponentsDemo.vue`

## TypeScript Support

All components are fully typed with TypeScript. Import types as needed:

```typescript
import type { ButtonVariants } from '@/src/components/ui/button-variants'
```

## Contributing

Feel free to customize these components for your needs. They're designed to be owned by you, not installed from npm.

---

Built with ❤️ using Vue 3, Radix Vue, and Tailwind CSS
