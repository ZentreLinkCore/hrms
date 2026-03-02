<template>
  <div class="container mx-auto p-8 space-y-8">
    <h1 class="text-3xl font-bold">Shadcn-Vue UI Components Demo</h1>

    <!-- Buttons -->
    <Card>
      <CardHeader>
        <CardTitle>Buttons</CardTitle>
        <CardDescription>Different button variants and sizes</CardDescription>
      </CardHeader>
      <CardContent class="flex flex-wrap gap-4">
        <Button>Default</Button>
        <Button variant="secondary">Secondary</Button>
        <Button variant="destructive">Destructive</Button>
        <Button variant="outline">Outline</Button>
        <Button variant="ghost">Ghost</Button>
        <Button variant="link">Link</Button>
        <Button size="sm">Small</Button>
        <Button size="lg">Large</Button>
        <Button size="icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </Button>
      </CardContent>
    </Card>

    <!-- Inputs -->
    <Card>
      <CardHeader>
        <CardTitle>Form Elements</CardTitle>
        <CardDescription>Input fields with labels</CardDescription>
      </CardHeader>
      <CardContent class="space-y-4">
        <div class="space-y-2">
          <Label for="email">Email</Label>
          <Input id="email" v-model="email" type="email" placeholder="Enter your email" />
        </div>
        <div class="space-y-2">
          <Label for="message">Message</Label>
          <Textarea id="message" placeholder="Type your message here." />
        </div>
        <div class="flex items-center space-x-2">
          <Checkbox id="terms" />
          <Label for="terms">Accept terms and conditions</Label>
        </div>
        <div class="flex items-center space-x-2">
          <Switch id="airplane-mode" />
          <Label for="airplane-mode">Airplane Mode</Label>
        </div>
      </CardContent>
    </Card>

    <!-- Badges -->
    <Card>
      <CardHeader>
        <CardTitle>Badges</CardTitle>
        <CardDescription>Different badge variants</CardDescription>
      </CardHeader>
      <CardContent class="flex flex-wrap gap-4">
        <Badge>Default</Badge>
        <Badge variant="secondary">Secondary</Badge>
        <Badge variant="destructive">Destructive</Badge>
        <Badge variant="outline">Outline</Badge>
      </CardContent>
    </Card>

    <!-- Alerts -->
    <Card>
      <CardHeader>
        <CardTitle>Alerts</CardTitle>
        <CardDescription>Informational messages</CardDescription>
      </CardHeader>
      <CardContent class="space-y-4">
        <Alert>
          <AlertTitle>Heads up!</AlertTitle>
          <AlertDescription>
            This is a default alert with important information.
          </AlertDescription>
        </Alert>
        <Alert variant="destructive">
          <AlertTitle>Error</AlertTitle>
          <AlertDescription>
            Something went wrong. Please try again.
          </AlertDescription>
        </Alert>
      </CardContent>
    </Card>

    <!-- Avatar -->
    <Card>
      <CardHeader>
        <CardTitle>Avatars</CardTitle>
        <CardDescription>User profile images</CardDescription>
      </CardHeader>
      <CardContent class="flex gap-4">
        <Avatar>
          <AvatarImage src="https://github.com/shadcn.png" alt="@shadcn" />
          <AvatarFallback>CN</AvatarFallback>
        </Avatar>
        <Avatar>
          <AvatarFallback>JD</AvatarFallback>
        </Avatar>
      </CardContent>
    </Card>

    <!-- Dialog -->
    <Card>
      <CardHeader>
        <CardTitle>Dialog</CardTitle>
        <CardDescription>Modal dialogs</CardDescription>
      </CardHeader>
      <CardContent>
        <Dialog>
          <DialogTrigger as-child>
            <Button variant="outline">Open Dialog</Button>
          </DialogTrigger>
          <DialogContent>
            <DialogTitle>Are you sure?</DialogTitle>
            <DialogDescription>
              This action cannot be undone. This will permanently delete your account
              and remove your data from our servers.
            </DialogDescription>
            <div class="flex justify-end gap-4 mt-4">
              <Button variant="outline">Cancel</Button>
              <Button variant="destructive">Delete</Button>
            </div>
          </DialogContent>
        </Dialog>
      </CardContent>
    </Card>

    <!-- Skeleton -->
    <Card>
      <CardHeader>
        <CardTitle>Skeleton</CardTitle>
        <CardDescription>Loading placeholders</CardDescription>
      </CardHeader>
      <CardContent class="space-y-4">
        <Skeleton class="h-12 w-full" />
        <Skeleton class="h-12 w-3/4" />
        <Skeleton class="h-12 w-1/2" />
      </CardContent>
    </Card>

    <Separator />

    <div class="text-center text-muted-foreground text-sm">
      Built with Shadcn-Vue Components
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import {
  Button,
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
  Input,
  Label,
  Textarea,
  Badge,
  Alert,
  AlertTitle,
  AlertDescription,
  Avatar,
  AvatarImage,
  AvatarFallback,
  Checkbox,
  Switch,
  Dialog,
  DialogTrigger,
  DialogContent,
  DialogTitle,
  DialogDescription,
  Skeleton,
  Separator,
} from '@/src/components/ui'

const email = ref('')
</script>
